<?php

namespace App\Http\Controllers\API\Patients;

use App\Http\Controllers\AppBaseController;
use App\Models\Appointment;
use App\Models\DentalInvoice;
use App\Models\DentalPayment;
use App\Models\RewardTransaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientPortalController extends AppBaseController
{
    // ── Guard helper ──────────────────────────────────────────────────────

    private function patient(Request $request)
    {
        return $request->user(); // Sanctum patient
    }

    // ── 1. Dashboard summary ──────────────────────────────────────────────

    public function dashboard(Request $request): JsonResponse
    {
        try {
            $patient = $this->patient($request);
            $this->linkOrphanAppointments($patient);

            $upcoming = Appointment::with(['doctor', 'relatedService'])
                ->where('patient_id', $patient->id)
                ->whereDate('date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('date')->orderBy('start_time')
                ->limit(3)
                ->get();

            $outstandingBalance = $patient->outstanding_balance;

            $recentInvoices = DentalInvoice::where('patient_id', $patient->id)
                ->whereIn('status', ['issued', 'partially_paid'])
                ->latest()
                ->limit(3)
                ->get(['id', 'invoice_number', 'total', 'paid_amount', 'status', 'currency']);

            return $this->sendResponse([
                'patient'             => [
                    'id'           => $patient->id,
                    'name'         => $patient->name,
                    'phone'        => $patient->phone,
                    'total_points' => $patient->total_points,
                ],
                'upcoming_appointments' => $this->formatAppointments($upcoming),
                'outstanding_balance'   => $outstandingBalance,
                'recent_invoices'       => $recentInvoices,
                'stats' => [
                    'total_appointments' => Appointment::where('patient_id', $patient->id)->count(),
                    'completed'          => Appointment::where('patient_id', $patient->id)
                                               ->where('status', 'completed')->count(),
                    'reward_points'      => $patient->total_points,
                ],
            ], __('Dashboard loaded'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 2. My Appointments ────────────────────────────────────────────────

    public function appointments(Request $request): JsonResponse
    {
        try {
            $patient = $this->patient($request);
            $this->linkOrphanAppointments($patient);

            $query = Appointment::with(['doctor', 'relatedService'])
                ->where('patient_id', $patient->id)
                ->orderByDesc('date')
                ->orderByDesc('start_time');

            // Filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('from')) {
                $query->whereDate('date', '>=', $request->from);
            }
            if ($request->filled('to')) {
                $query->whereDate('date', '<=', $request->to);
            }

            $appointments = $query->paginate($request->get('per_page', 10));

            return $this->sendResponse([
                'appointments' => $this->formatAppointments($appointments->items()),
                'pagination'   => [
                    'current_page' => $appointments->currentPage(),
                    'last_page'    => $appointments->lastPage(),
                    'total'        => $appointments->total(),
                    'per_page'     => $appointments->perPage(),
                ],
            ], __('Appointments loaded'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 3. Single appointment detail ──────────────────────────────────────

    public function appointmentDetail(Request $request, int $id): JsonResponse
    {
        try {
            $patient     = $this->patient($request);
            $appointment = Appointment::with(['doctor', 'relatedService'])
                ->where('patient_id', $patient->id)
                ->where('id', $id)
                ->first();

            if (!$appointment) {
                return $this->sendError(__('Appointment not found'), 404);
            }

            return $this->sendResponse(
                $this->formatAppointment($appointment),
                __('Appointment loaded')
            );
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 4. My Invoices ────────────────────────────────────────────────────

    public function invoices(Request $request): JsonResponse
    {
        try {
            $patient = $this->patient($request);

            $query = DentalInvoice::where('patient_id', $patient->id)->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $invoices = $query->paginate($request->get('per_page', 10));

            $formatted = $invoices->items();
            foreach ($formatted as &$inv) {
                $inv->remaining_balance = $inv->remaining_balance;
            }

            return $this->sendResponse([
                'invoices'   => $formatted,
                'summary'    => [
                    'total_invoiced'    => DentalInvoice::where('patient_id', $patient->id)
                                              ->whereIn('status', ['issued','partially_paid','paid'])
                                              ->sum('total'),
                    'total_paid'        => DentalInvoice::where('patient_id', $patient->id)
                                              ->whereIn('status', ['issued','partially_paid','paid'])
                                              ->sum('paid_amount'),
                    'outstanding_balance' => $patient->outstanding_balance,
                ],
                'pagination' => [
                    'current_page' => $invoices->currentPage(),
                    'last_page'    => $invoices->lastPage(),
                    'total'        => $invoices->total(),
                ],
            ], __('Invoices loaded'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 5. Single invoice detail ──────────────────────────────────────────

    public function invoiceDetail(Request $request, int $id): JsonResponse
    {
        try {
            $patient = $this->patient($request);
            $invoice = DentalInvoice::with(['items.service', 'payments', 'appointment.doctor'])
                ->where('patient_id', $patient->id)
                ->where('id', $id)
                ->first();

            if (!$invoice) {
                return $this->sendError(__('Invoice not found'), 404);
            }

            return $this->sendResponse([
                'invoice'           => $invoice,
                'remaining_balance' => $invoice->remaining_balance,
                'is_fully_paid'     => $invoice->is_fully_paid,
            ], __('Invoice loaded'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 6. Download invoice PDF ───────────────────────────────────────────

    public function invoicePdf(Request $request, int $id)
    {
        try {
            $patient = $this->patient($request);
            $invoice = DentalInvoice::with(['items.service', 'payments'])
                ->where('patient_id', $patient->id)
                ->where('id', $id)
                ->firstOrFail();

            $pdf = app('dompdf.wrapper')
                ->loadView('admin.dental_invoices.pdf', compact('invoice'))
                ->setPaper('a4', 'portrait');

            return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 7. My Reward Points ───────────────────────────────────────────────

    public function rewards(Request $request): JsonResponse
    {
        try {
            $patient = $this->patient($request);

            $transactions = RewardTransaction::where('patient_id', $patient->id)
                ->latest()
                ->paginate($request->get('per_page', 15));

            return $this->sendResponse([
                'total_points'   => $patient->total_points,
                'transactions'   => $transactions->items(),
                'pagination'     => [
                    'current_page' => $transactions->currentPage(),
                    'last_page'    => $transactions->lastPage(),
                    'total'        => $transactions->total(),
                ],
                'breakdown' => [
                    'earned'   => RewardTransaction::where('patient_id', $patient->id)
                                      ->where('type', 'earn')->sum('points'),
                    'redeemed' => abs(RewardTransaction::where('patient_id', $patient->id)
                                      ->where('type', 'redeem')->sum('points')),
                ],
            ], __('Rewards loaded'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 8. Link a guest booking to the logged-in patient ─────────────────

    public function claimAppointment(Request $request, int $id): JsonResponse
    {
        try {
            $patient = $this->patient($request);
            $appointment = Appointment::with(['doctor', 'relatedService'])->find($id);

            if (!$appointment) {
                return $this->sendError(__('Appointment not found'), 404);
            }

            if ($appointment->patient_id && (int) $appointment->patient_id !== (int) $patient->id) {
                return $this->sendError(__('Appointment already linked to another account'), 403);
            }

            if (!$appointment->patient_id) {
                $appointment->update([
                    'patient_id'   => $patient->id,
                    'client_name'  => $appointment->client_name ?: $patient->name,
                    'client_phone' => $appointment->client_phone ?: $patient->phone,
                    'client_email' => $appointment->client_email ?: $patient->email,
                ]);
                $appointment->refresh()->load(['doctor', 'relatedService']);
            }

            return $this->sendResponse(
                $this->formatAppointment($appointment),
                __('Appointment linked to your account')
            );
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── 9. Update profile ─────────────────────────────────────────────────

    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $patient = $this->patient($request);

            $validated = $request->validate([
                'name'    => 'sometimes|string|max:255',
                'email'   => 'sometimes|email|unique:patients,email,' . $patient->id,
                'address' => 'sometimes|string',
                'preferred_language' => 'sometimes|in:ar,en',
            ]);

            $patient->update($validated);

            return $this->sendResponse($patient->fresh(), __('Profile updated'));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    // ── Private helpers ───────────────────────────────────────────────────

    /** Attach recent guest bookings that match this patient's phone or email. */
    private function linkOrphanAppointments($patient): int
    {
        $phones = $this->phoneDigitVariants($patient->phone);
        if (empty($phones) && empty($patient->email)) {
            return 0;
        }

        $query = Appointment::whereNull('patient_id')
            ->where('created_at', '>=', now()->subDays(90));

        $query->where(function ($q) use ($phones, $patient) {
            foreach ($phones as $digits) {
                $q->orWhereRaw(
                    'REPLACE(REPLACE(REPLACE(REPLACE(client_phone, " ", ""), "-", ""), "+", ""), "(", "") LIKE ?',
                    ['%' . $digits . '%']
                );
            }
            if ($patient->email) {
                $q->orWhere('client_email', $patient->email);
            }
        });

        $linked = 0;
        foreach ($query->get() as $appointment) {
            $appointment->update([
                'patient_id'   => $patient->id,
                'client_name'  => $appointment->client_name ?: $patient->name,
                'client_phone' => $appointment->client_phone ?: $patient->phone,
                'client_email' => $appointment->client_email ?: $patient->email,
            ]);
            $linked++;
        }

        return $linked;
    }

    /** @return string[] last-9-digit variants for fuzzy phone match */
    private function phoneDigitVariants(?string $phone): array
    {
        if (!$phone) {
            return [];
        }

        $digits = preg_replace('/\D/', '', $phone);
        $variants = [];

        if (strlen($digits) >= 9) {
            $variants[] = substr($digits, -9);
        }
        if (strlen($digits) >= 10) {
            $variants[] = substr($digits, -10);
        }
        if ($digits) {
            $variants[] = $digits;
        }

        return array_values(array_unique(array_filter($variants)));
    }

    // ── Private formatters ────────────────────────────────────────────────

    private function formatAppointments($appointments): array
    {
        return collect($appointments)->map(fn($a) => $this->formatAppointment($a))->values()->all();
    }

    private function formatAppointment(Appointment $appt): array
    {
        return [
            'id'          => $appt->id,
            'reference'   => 'APT-' . str_pad($appt->id, 6, '0', STR_PAD_LEFT),
            'date'        => $appt->date?->format('Y-m-d'),
            'date_label'  => $appt->date?->translatedFormat('l، j F Y'),
            'start_time'  => $appt->start_time
                                 ? Carbon::parse($appt->start_time)->format('h:i A')
                                 : null,
            'end_time'    => $appt->end_time
                                 ? Carbon::parse($appt->end_time)->format('h:i A')
                                 : null,
            'status'      => $appt->status,
            'status_label' => Appointment::statusLabel($appt->status),
            'status_color' => Appointment::statusColor($appt->status),
            'doctor'      => $appt->doctor ? [
                'id'        => $appt->doctor->id,
                'name'      => $appt->doctor->name,
                'specialty' => $appt->doctor->specialty,
                'image'     => $appt->doctor->image,
            ] : null,
            'service'     => $appt->relatedService ? [
                'id'    => $appt->relatedService->id,
                'title' => $appt->relatedService->title,
            ] : null,
            'notes'       => $appt->notes,
        ];
    }
}
