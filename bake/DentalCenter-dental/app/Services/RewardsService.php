<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DentalInvoice;
use App\Models\Patient;
use App\Models\RewardPoint;
use App\Models\RewardTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RewardsService
{
    // ── Default point rules (used when no DB rule found) ──────────────────
    const DEFAULT_EARN_PER_COMPLETED  = 50;   // points per completed appointment
    const DEFAULT_REDEMPTION_RATIO    = 10;   // 10 points = 1 currency unit
    const DEFAULT_EXPIRY_DAYS         = 365;  // points expire after 1 year

    // ── Auto-earn on appointment complete ─────────────────────────────────

    /**
     * Called from AppointmentController::complete()
     * Awards points to the patient for completing an appointment.
     */
    public function earnForCompletedAppointment(Appointment $appointment): ?RewardTransaction
    {
        if (!$appointment->patient_id) return null;

        $patient = $appointment->patient;
        if (!$patient) return null;

        // Find the active earn rule, or use default
        $rule   = RewardPoint::active()->earnType()->first();
        $points = $rule ? $rule->points : self::DEFAULT_EARN_PER_COMPLETED;

        if ($points <= 0) return null;

        try {
            return DB::transaction(function () use ($patient, $points, $rule, $appointment) {
                return $patient->awardPoints(
                    $points,
                    $rule?->id,
                    __('Earned for completing appointment on :date', ['date' => $appointment->date]),
                    $appointment
                );
            });
        } catch (\Exception $e) {
            Log::error('RewardsService::earnForCompletedAppointment — ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'patient_id'     => $patient->id,
            ]);
            return null;
        }
    }

    // ── Redeem points → apply discount on invoice ─────────────────────────

    /**
     * Redeems a given number of points for a patient and applies
     * the equivalent discount to an invoice.
     *
     * @param  Patient       $patient
     * @param  DentalInvoice $invoice
     * @param  int           $pointsToRedeem
     * @return array{success: bool, discount: float, message: string}
     */
    public function redeemPointsForInvoice(
        Patient      $patient,
        DentalInvoice $invoice,
        int          $pointsToRedeem
    ): array {
        // Guard: patient must have enough points
        if ($patient->total_points < $pointsToRedeem) {
            return [
                'success' => false,
                'discount' => 0,
                'message' => __('Insufficient points. Patient has :points pts, tried to redeem :req pts.', [
                    'points' => $patient->total_points,
                    'req'    => $pointsToRedeem,
                ]),
            ];
        }

        // Guard: points must be positive
        if ($pointsToRedeem <= 0) {
            return ['success' => false, 'discount' => 0, 'message' => __('Points must be greater than zero.')];
        }

        // Guard: invoice must be in a redeemable state
        if (!in_array($invoice->status, [DentalInvoice::STATUS_DRAFT, DentalInvoice::STATUS_ISSUED])) {
            return [
                'success' => false,
                'discount' => 0,
                'message' => __('Points can only be redeemed on draft or issued invoices.'),
            ];
        }

        // Calculate discount value
        $ratio         = self::DEFAULT_REDEMPTION_RATIO; // 10 pts = 1 ILS
        $discountValue = round($pointsToRedeem / $ratio, 2);

        // Cap discount at invoice total
        $maxDiscount   = $invoice->total - $invoice->paid_amount;
        $discountValue = min($discountValue, $maxDiscount);

        // Recalculate points actually redeemed (in case we capped)
        $actualPoints  = (int) ceil($discountValue * $ratio);

        try {
            return DB::transaction(function () use (
                $patient, $invoice, $actualPoints, $discountValue
            ) {
                // 1. Deduct points from patient
                $patient->deductPoints(
                    $actualPoints,
                    __('Redeemed :pts pts as ₪:val discount on invoice #:inv', [
                        'pts' => $actualPoints,
                        'val' => $discountValue,
                        'inv' => $invoice->invoice_number,
                    ]),
                    $invoice
                );

                // 2. Apply discount to invoice
                $newDiscount = $invoice->discount_amount + $discountValue;
                $invoice->update(['discount_amount' => $newDiscount]);
                $invoice->recalculate(); // triggers model method to update subtotal/total

                return [
                    'success'  => true,
                    'discount' => $discountValue,
                    'points_used' => $actualPoints,
                    'message'  => __('Successfully redeemed :pts points for ₪:val discount.', [
                        'pts' => $actualPoints,
                        'val' => $discountValue,
                    ]),
                ];
            });
        } catch (\Exception $e) {
            Log::error('RewardsService::redeemPointsForInvoice — ' . $e->getMessage());
            return ['success' => false, 'discount' => 0, 'message' => $e->getMessage()];
        }
    }

    // ── Manual admin adjustment ────────────────────────────────────────────

    public function adminAdjustPoints(Patient $patient, int $points, string $notes): RewardTransaction
    {
        return DB::transaction(fn() => $patient->adjustPoints($points, $notes));
    }

    // ── Expiry (run via scheduler) ─────────────────────────────────────────

    /**
     * Expires points earned more than EXPIRY_DAYS ago for patients
     * whose balance would otherwise be lost.
     * Run: $schedule->call([app(RewardsService::class), 'expireOldPoints'])->monthly()
     */
    public function expireOldPoints(): int
    {
        $cutoff  = now()->subDays(self::DEFAULT_EXPIRY_DAYS);
        $expired = 0;

        // Find patients with earn transactions older than cutoff that haven't been expired
        $candidates = RewardTransaction::where('type', 'earn')
            ->where('created_at', '<', $cutoff)
            ->whereNull('expired_at')
            ->with('patient')
            ->get()
            ->groupBy('patient_id');

        foreach ($candidates as $patientId => $transactions) {
            $patient      = $transactions->first()->patient;
            if (!$patient || $patient->total_points <= 0) continue;

            $expiringPts  = $transactions->sum('points');
            $deductAmount = min($expiringPts, $patient->total_points);

            if ($deductAmount <= 0) continue;

            try {
                DB::transaction(function () use ($patient, $deductAmount, $transactions) {
                    $patient->deductPoints(
                        $deductAmount,
                        __('Points expired (older than :days days)', ['days' => self::DEFAULT_EXPIRY_DAYS])
                    );
                    $transactions->each->update(['expired_at' => now()]);
                });
                $expired++;
            } catch (\Exception $e) {
                Log::error('RewardsService::expireOldPoints — patient ' . $patientId . ': ' . $e->getMessage());
            }
        }

        return $expired;
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    /** How many currency units are X points worth? */
    public function pointsToValue(int $points): float
    {
        return round($points / self::DEFAULT_REDEMPTION_RATIO, 2);
    }

    /** How many points are needed to get a given discount value? */
    public function valueToPoints(float $value): int
    {
        return (int) ceil($value * self::DEFAULT_REDEMPTION_RATIO);
    }

    /** Get summary for a patient */
    public function patientSummary(Patient $patient): array
    {
        $earned   = RewardTransaction::where('patient_id', $patient->id)->where('type', 'earn')->sum('points');
        $redeemed = RewardTransaction::where('patient_id', $patient->id)->where('type', 'redeem')->sum(DB::raw('ABS(points)'));

        return [
            'total_points'   => $patient->total_points,
            'lifetime_earned' => (int) $earned,
            'total_redeemed' => (int) $redeemed,
            'value'          => $this->pointsToValue($patient->total_points),
        ];
    }
}
