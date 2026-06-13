<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Lead;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class BookingService
{
    protected AvailabilityService $availabilityService;

    public function __construct(AvailabilityService $availabilityService)
    {
        $this->availabilityService = $availabilityService;
    }

    // ── Create appointment ────────────────────────────────────────────────

    /**
     * Create a new appointment with race-condition-safe conflict detection.
     *
     * @param  array  $data
     * @param  mixed  $resource  Doctor or Consultant instance
     * @return Appointment
     * @throws Exception
     */
    public function createAppointment(array $data, $resource = null): Appointment
    {
        return DB::transaction(function () use ($data, $resource) {

            // ── Validate slot availability ────────────────────────────────
            if ($resource && !empty($data['date']) && !empty($data['start_time']) && !empty($data['end_time'])) {
                $this->assertSlotAvailable($resource, $data['date'], $data['start_time'], $data['end_time']);
            }

            // ── Lock and claim the TimeSlot if pre-generated ─────────────
            $timeSlot = null;
            if (!empty($data['date']) && !empty($data['start_time']) && !empty($data['end_time'])) {
                $doctorId = $data['doctor_id'] ?? ($resource ? $resource->id : null);
                if ($doctorId) {
                    $timeSlot = TimeSlot::where('doctor_id', $doctorId)
                        ->where('date', $data['date'])
                        ->where('start_time', $data['start_time'])
                        ->where('end_time', $data['end_time'])
                        ->lockForUpdate()
                        ->first();

                    if ($timeSlot && $timeSlot->status !== 'available') {
                        throw new Exception(
                            "The slot {$data['start_time']}–{$data['end_time']} on {$data['date']} is already booked."
                        );
                    }
                }
            }

            // ── Auto-create lead for guest bookings (no patient_id) ───────
            if (empty($data['patient_id']) && !empty($data['client_phone'])) {
                $lead = Lead::firstOrCreate(
                    ['phone' => $data['client_phone']],
                    [
                        'name'             => $data['client_name'] ?? 'Unknown',
                        'email'            => $data['client_email'] ?? null,
                        'source'           => 'booking_form',
                        'service_interest' => !empty($data['related_service_id'])
                            ? optional(\App\Models\Services::find($data['related_service_id']))->title
                            : null,
                        'status' => 'new',
                    ]
                );

                $data['lead_id'] = $lead->id;
            }

            // ── Bootstrap required fields ─────────────────────────────────
            if (empty($data['appointment_time']) && !empty($data['date']) && !empty($data['start_time'])) {
                $data['appointment_time'] = $data['date'] . ' ' . $data['start_time'];
            }

            $data['status']         = $data['status'] ?? 'pending';
            $data['status_history'] = [
                [
                    'status'    => $data['status'],
                    'timestamp' => now()->toIso8601String(),
                    'note'      => 'Appointment created via booking form',
                ],
            ];

            $appointment = Appointment::create($data);

            // ── Mark TimeSlot as booked ────────────────────────────────────
            if ($timeSlot && $timeSlot->status === 'available') {
                $timeSlot->markBooked($appointment);
            }

            // ── Dispatch WhatsApp confirmation (non-blocking) ─────────────
            if (!empty($appointment->patient_id) || !empty($appointment->client_phone)) {
                $this->dispatchConfirmation($appointment);
            }

            return $appointment;
        });
    }

    // ── Reschedule appointment ────────────────────────────────────────────

    /**
     * Reschedule an existing appointment to a new slot.
     * Atomically marks the old appointment as rescheduled and creates a new one.
     *
     * @param  Appointment $old
     * @param  string      $newDate      Y-m-d
     * @param  string      $newStartTime H:i
     * @param  string      $newEndTime   H:i
     * @param  mixed       $resource     Doctor or Consultant (same as original if null)
     * @return Appointment  The new appointment
     * @throws Exception
     */
    public function rescheduleAppointment(
        Appointment $old,
        string      $newDate,
        string      $newStartTime,
        string      $newEndTime,
        $resource   = null
    ): Appointment {
        return DB::transaction(function () use ($old, $newDate, $newStartTime, $newEndTime, $resource) {

            // Resolve the resource if not passed
            if (!$resource && $old->doctor_id) {
                $resource = \App\Models\Doctor::find($old->doctor_id);
            } elseif (!$resource && $old->consultant_id) {
                $resource = \App\Models\Consultant::find($old->consultant_id);
            }

            // Validate the new slot
            if ($resource) {
                $this->assertSlotAvailable($resource, $newDate, $newStartTime, $newEndTime);
            }

            // Mark the old appointment as rescheduled
            $old->update([
                'status' => Appointment::STATUS_RESCHEDULED,
            ]);

            // Build data for new appointment (inherit all details from old)
            $newData = [
                'patient_id'        => $old->patient_id,
                'doctor_id'         => $old->doctor_id,
                'consultant_id'     => $old->consultant_id,
                'related_service_id' => $old->related_service_id,
                'client_name'       => $old->client_name,
                'client_email'      => $old->client_email,
                'client_phone'      => $old->client_phone,
                'date'              => $newDate,
                'start_time'        => $newStartTime,
                'end_time'          => $newEndTime,
                'appointment_time'  => $newDate . ' ' . $newStartTime,
                'notes'             => $old->notes,
                'source'            => $old->source,
                'status'            => 'pending',
                'status_history'    => [
                    [
                        'status'    => 'pending',
                        'timestamp' => now()->toIso8601String(),
                        'note'      => 'Rescheduled from appointment #' . $old->id,
                    ],
                ],
            ];

            $newAppointment = Appointment::create($newData);

            // Notify the patient about the reschedule
            $this->dispatchRescheduleNotification($newAppointment, $old);

            return $newAppointment;
        });
    }

    // ── Slot validation ───────────────────────────────────────────────────

    /**
     * Assert a slot is available — throws if not.
     * Uses a DB-level SELECT FOR UPDATE to prevent race conditions.
     */
    private function assertSlotAvailable($resource, string $date, string $startTime, string $endTime): void
    {
        // DB-level overlap check with row lock to prevent double-booking
        $foreignKey = strtolower(class_basename($resource)) . '_id';

        $reqStart = date('H:i', strtotime($startTime));
        $reqEnd   = date('H:i', strtotime($endTime));

        $conflicting = Appointment::where($foreignKey, $resource->id)
            ->where('date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_time', '<', $reqEnd)
            ->where('end_time',   '>',  $reqStart)
            ->lockForUpdate()
            ->first();

        if ($conflicting) {
            throw new Exception(
                "The slot {$reqStart}–{$reqEnd} on {$date} is already booked. Please choose another time."
            );
        }

        // Secondary check via AvailabilityService (includes vacation exclusion)
        if (!$this->availabilityService->isSlotAvailable($resource, $date, $startTime, $endTime)) {
            throw new Exception(
                "The slot {$reqStart}–{$reqEnd} on {$date} is not available."
            );
        }
    }

    // ── Notification dispatchers ──────────────────────────────────────────

    private function dispatchConfirmation(Appointment $appointment): void
    {
        try {
            // Will be wired to WhatsApp job in Step 6
            // For now: queue it if the job class exists
            if (class_exists(\App\Jobs\SendAppointmentConfirmationJob::class)) {
                \App\Jobs\SendAppointmentConfirmationJob::dispatch($appointment)
                    ->onQueue('notifications');
            }
        } catch (\Throwable $e) {
            // Never break booking flow due to notification failure
            \Illuminate\Support\Facades\Log::error('Booking confirmation dispatch failed: ' . $e->getMessage());
        }
    }

    private function dispatchRescheduleNotification(Appointment $new, Appointment $old): void
    {
        try {
            if (class_exists(\App\Jobs\SendRescheduleNotificationJob::class)) {
                \App\Jobs\SendRescheduleNotificationJob::dispatch($new, $old)
                    ->onQueue('notifications');
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Reschedule notification dispatch failed: ' . $e->getMessage());
        }
    }
}
