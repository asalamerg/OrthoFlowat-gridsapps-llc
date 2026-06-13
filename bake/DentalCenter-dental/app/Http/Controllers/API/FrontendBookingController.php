<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BookingAttempt;
use App\Models\Consultant;
use App\Models\Doctor;
use App\Models\DoctorVacation;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Services;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Laravel\Sanctum\PersonalAccessToken;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FrontendBookingController extends Controller
{
    protected AvailabilityService $availabilityService;
    protected BookingService      $bookingService;

    public function __construct(
        AvailabilityService $availabilityService,
        BookingService      $bookingService
    ) {
        $this->availabilityService = $availabilityService;
        $this->bookingService      = $bookingService;
    }

    // ── 1. Booking config ─────────────────────────────────────────────────

    public function getConfig(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data'   => [
                'booking_enabled'          => true,
                'allow_guests'             => true,
                'min_advanced_booking_days' => 1,
                'max_advanced_booking_days' => 30,
            ],
        ]);
    }

    // ── 2. Available services ─────────────────────────────────────────────

    public function getServices(): JsonResponse
    {
        $services = Services::with('translations')
            ->status()
            ->bookable()
            ->orderBy('order')
            ->get()
            ->map(fn($s) => [
                'id'               => $s->id,
                'title'            => $s->title,
                'slug'             => $s->slug,
                'image'            => $s->image,
                'short_description' => $s->short_description,
                'price'            => $s->price,
                'formatted_price'  => $s->formatted_price,
                'duration_minutes' => $s->duration_minutes,
            ]);

        return response()->json(['status' => true, 'data' => $services]);
    }

    // ── 3. Available resources (doctors / consultants) ────────────────────

    public function getResources(Request $request): JsonResponse
    {
        $type = $request->get('type') ?? $request->get('resource_type', 'doctor');
        $serviceId = $request->filled('service_id') ? (int) $request->get('service_id') : null;

        if ($type === 'doctor') {
            $query = Doctor::with(['translations', 'schedules'])
                ->active()
                ->bookable()
                ->whereHas('schedules');

            if ($serviceId) {
                $query->whereHas('services', fn($q) => $q->where('services.id', $serviceId));
            }

            $doctors = $query->get();
            $doctors = $this->filterDoctorsWithAvailableSlots($doctors);

            $resources = $doctors->map(fn($d) => [
                'id'                    => $d->id,
                'name'                  => $d->name,
                'title'                 => $d->title,
                'specialty'             => $d->specialty,
                'image'                 => $d->image,
                'slug'                  => $d->slug,
                'consultation_duration'  => $d->consultation_duration,
                'experience_years'      => $d->experience_years,
            ]);
        } else {
            $resources = Consultant::with('schedules')
                ->status()
                ->get()
                ->map(fn($c) => [
                    'id'    => $c->id,
                    'name'  => $c->name,
                    'email' => $c->email,
                ]);
        }

        return response()->json(['status' => true, 'data' => $resources]);
    }

    /**
     * Filter doctors to only those who have at least one available slot
     * within the upcoming booking window.
     */
    private function filterDoctorsWithAvailableSlots($doctors): \Illuminate\Support\Collection
    {
        if ($doctors->isEmpty()) {
            return $doctors;
        }

        $minDays = 1;
        $maxDays = 30;
        $checkDays = min($maxDays, 14); // check up to 14 days ahead for performance
        $datesToCheck = [];
        $today = Carbon::today();
        for ($i = $minDays; $i <= $checkDays; $i++) {
            $datesToCheck[] = $today->copy()->addDays($i)->format('Y-m-d');
        }

        $doctorIds = $doctors->pluck('id');

        // Batch-load all schedules, appointments, and vacations
        $schedulesByDoctor = Schedule::where('scheduleable_type', Doctor::class)
            ->whereIn('scheduleable_id', $doctorIds)
            ->get()
            ->groupBy('scheduleable_id');

        $appointmentsByDoctor = Appointment::whereIn('doctor_id', $doctorIds)
            ->whereIn('date', $datesToCheck)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get()
            ->groupBy('doctor_id');

        $vacationsByDoctor = DoctorVacation::whereIn('doctor_id', $doctorIds)
            ->whereIn('vacation_date', $datesToCheck)
            ->get()
            ->groupBy('doctor_id');

        return $doctors->filter(function ($doctor) use (
            $datesToCheck, $schedulesByDoctor, $appointmentsByDoctor, $vacationsByDoctor
        ) {
            $schedules = $schedulesByDoctor->get($doctor->id, collect());
            $appointments = $appointmentsByDoctor->get($doctor->id, collect());
            $vacations = $vacationsByDoctor->get($doctor->id, collect());

            foreach ($datesToCheck as $date) {
                $carbonDate = Carbon::parse($date);
                $dayOfWeek = $carbonDate->dayOfWeek;

                $schedule = $schedules->firstWhere('day_of_week', $dayOfWeek);
                if (!$schedule) {
                    continue;
                }

                // Full-day vacation
                if ($vacations->where('vacation_date', $date)->whereNull('start_time')->isNotEmpty()) {
                    continue;
                }

                $duration = (int) $schedule->duration;
                $buffer = (int) ($schedule->buffer_time ?? 0);
                $startTime = Carbon::parse($date . ' ' . Carbon::parse($schedule->start_time)->format('H:i'));
                $endTime = Carbon::parse($date . ' ' . Carbon::parse($schedule->end_time)->format('H:i'));

                if ($duration <= 0) {
                    continue;
                }

                $current = $startTime->copy();

                while ($current->copy()->addMinutes($duration)->lte($endTime)) {
                    $slotEnd = $current->copy()->addMinutes($duration);

                    // Check if any booked appointment overlaps this slot
                    $overlapsAppointment = $appointments->contains(function ($appt) use ($current, $slotEnd) {
                        $apptStart = $appt->start_time ? Carbon::parse($appt->date->format('Y-m-d') . ' ' . Carbon::parse($appt->start_time)->format('H:i')) : null;
                        $apptEnd = $appt->end_time ? Carbon::parse($appt->date->format('Y-m-d') . ' ' . Carbon::parse($appt->end_time)->format('H:i')) : null;
                        if (!$apptStart || !$apptEnd) return false;
                        return $current->lt($apptEnd) && $slotEnd->gt($apptStart);
                    });

                    // Check if a partial vacation blocks this slot
                    $blockedByVacation = $vacations->filter(function ($v) use ($date, $current, $slotEnd) {
                        if (!$v->start_time || !$v->end_time) return false;
                        if ($v->vacation_date !== $date) return false;
                        $vacStart = Carbon::parse($v->vacation_date->format('Y-m-d') . ' ' . Carbon::parse($v->start_time)->format('H:i'));
                        $vacEnd = Carbon::parse($v->vacation_date->format('Y-m-d') . ' ' . Carbon::parse($v->end_time)->format('H:i'));
                        return $current->lt($vacEnd) && $slotEnd->gt($vacStart);
                    })->isNotEmpty();

                    if (!$overlapsAppointment && !$blockedByVacation) {
                        return true; // at least one available slot found
                    }

                    $current->addMinutes($duration + $buffer);
                }
            }

            return false;
        })->values(); // reset keys
    }

    // ── 4. Available slots (now with vacation exclusion) ──────────────────

    public function getAvailability(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'resource_type' => 'required|in:doctor,consultant',
            'resource_id'   => 'required|integer',
            'date'          => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $type     = $request->resource_type;
        $date     = $request->date;
        $resource = $type === 'doctor'
            ? Doctor::find($request->resource_id)
            : Consultant::find($request->resource_id);

        if (!$resource) {
            return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
        }

        // AvailabilityService now handles vacation exclusion automatically
        $slots = $this->availabilityService->getAvailableSlots($resource, $date);

        // Filter to only available slots for the public API response
        $availableSlots = array_values(array_filter(
            $slots,
            fn($slot) => ($slot['available'] ?? true) === true
        ));

        // Ensure every slot includes explicit `available` for older frontends
        $availableSlots = array_map(function ($slot) {
            $slot['available'] = true;
            return $slot;
        }, $availableSlots);

        return response()->json([
            'status' => true,
            'data'   => [
                'date'            => $date,
                'resource_type'   => $type,
                'resource_id'     => $resource->id,
                'total_slots'     => count($slots),
                'available_slots' => count($availableSlots),
                'slots'           => $availableSlots,
            ],
        ]);
    }

    // ── 5. Submit booking ─────────────────────────────────────────────────

    public function submitBooking(Request $request): JsonResponse
    {
        $trustedPatientId = null;
        $authPatient = auth('api-patient')->user();

        // Production portal routes use auth:sanctum; local routes use auth:api-patient.
        if (!$authPatient instanceof Patient) {
            $requestUser = $request->user();
            if ($requestUser instanceof Patient) {
                $authPatient = $requestUser;
            }
        }

        if ($authPatient instanceof Patient) {
            $trustedPatientId = $authPatient->id;
        } elseif ($token = $request->bearerToken()) {
            $accessToken = PersonalAccessToken::findToken($token);
            if ($accessToken && $accessToken->tokenable instanceof Patient) {
                $trustedPatientId = $accessToken->tokenable_id;
            }
        }
        $request->merge(['patient_id' => $trustedPatientId]);

        $validator = Validator::make($request->all(), [
            'client_name'       => 'required_without:patient_id|string|max:255',
            'client_email'      => 'nullable|email',
            'client_phone'      => 'required_without:patient_id|string|max:30',
            'patient_id'        => 'nullable|exists:patients,id',
            'related_service_id' => 'nullable|exists:services,id',
            'resource_type'     => 'required|in:doctor,consultant',
            'resource_id'       => 'required|integer',
            'date'              => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time'        => 'required|date_format:H:i',
            'end_time'          => 'required|date_format:H:i|after:start_time',
            'notes'             => 'nullable|string|max:1000',
            'branch_id'         => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $type     = $request->resource_type;
        $resource = $type === 'doctor'
            ? Doctor::find($request->resource_id)
            : Consultant::find($request->resource_id);

        if (!$resource) {
            return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
        }

        try {
            $data = $request->only([
                'client_name', 'client_email', 'client_phone',
                'patient_id', 'related_service_id',
                'date', 'start_time', 'end_time', 'notes',
            ]);

            if ($trustedPatientId) {
                $data['patient_id'] = $trustedPatientId;
                $patient = Patient::find($trustedPatientId);
                if ($patient) {
                    $data['client_name']  = trim((string) ($data['client_name'] ?? '')) ?: $patient->name;
                    $data['client_phone'] = trim((string) ($data['client_phone'] ?? '')) ?: $patient->phone;
                    $data['client_email'] = trim((string) ($data['client_email'] ?? '')) ?: $patient->email;
                }
            } else {
                unset($data['patient_id']);
            }

            if ($request->filled('branch_id')) {
                $branchNote = 'OrthoFlow clinic (branch) id: ' . $request->input('branch_id');
                $data['notes'] = trim(($data['notes'] ?? '') . (empty($data['notes']) ? '' : "\n") . $branchNote);
            }

            $data[$type . '_id'] = $resource->id;
            $data['source']      = $trustedPatientId ? 'patient_portal' : 'booking_form';

            $appointment = $this->bookingService->createAppointment($data, $resource);

            // Load relations for the response
            $appointment->load(['doctor', 'patient', 'relatedService']);

            return response()->json([
                'status'  => true,
                'message' => __('Booking confirmed successfully. You will receive a confirmation shortly.'),
                'data'    => [
                    'id'             => $appointment->id,
                    'date'           => $appointment->date->format('Y-m-d'),
                    'start_time'     => Carbon($appointment->start_time)->format('H:i'),
                    'end_time'       => Carbon($appointment->end_time)->format('H:i'),
                    'status'         => $appointment->status,
                    'doctor_name'    => $appointment->doctor?->name,
                    'service_name'   => $appointment->relatedService?->title,
                    'patient_name'   => $appointment->patient?->name ?? $appointment->client_name,
                    'reference'      => 'APT-' . str_pad($appointment->id, 6, '0', STR_PAD_LEFT),
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // ── 6. Reschedule existing appointment ────────────────────────────────

    public function reschedule(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date'       => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json(['status' => false, 'message' => 'Appointment not found'], 404);
        }

        // Only pending or confirmed appointments can be rescheduled
        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return response()->json([
                'status'  => false,
                'message' => "Cannot reschedule a {$appointment->status} appointment.",
            ], 422);
        }

        // Verify the patient owns this appointment (if patient auth is present)
        $patientGuard = auth('api-patient');
        if (!$patientGuard->check()) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }
        $patientId = (int) $patientGuard->id();
        if (!$appointment->patient_id || (int) $appointment->patient_id !== $patientId) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $newAppointment = $this->bookingService->rescheduleAppointment(
                $appointment,
                $request->date,
                $request->start_time,
                $request->end_time
            );

            return response()->json([
                'status'  => true,
                'message' => __('Appointment rescheduled successfully.'),
                'data'    => [
                    'old_appointment_id' => $appointment->id,
                    'new_appointment_id' => $newAppointment->id,
                    'new_date'           => $newAppointment->date->format('Y-m-d'),
                    'new_start_time'     => $newAppointment->start_time,
                    'new_end_time'       => $newAppointment->end_time,
                    'status'             => $newAppointment->status,
                    'reference'          => 'APT-' . str_pad($newAppointment->id, 6, '0', STR_PAD_LEFT),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // ── 7. Record a booking attempt (failed slot lookup / booking) ─────────

    public function recordAttempt(Request $request): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'resource_type'       => 'nullable|string|in:doctor,consultant',
            'resource_id'         => 'nullable|integer',
            'service_id'          => 'nullable|integer',
            'branch_id'           => 'nullable|integer',
            'requested_date'      => 'nullable|date',
            'requested_start_time' => 'nullable|string|max:10',
            'requested_end_time'   => 'nullable|string|max:10',
            'patient_name'        => 'nullable|string|max:255',
            'patient_phone'       => 'nullable|string|max:50',
            'patient_email'       => 'nullable|email|max:255',
            'failure_reason'      => 'nullable|string|max:100',
            'notes'               => 'nullable|string|max:2000',
            'source'              => 'nullable|string|max:50',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validated->errors(),
            ], 422);
        }

        $attempt = BookingAttempt::create($validated->validated());

        return response()->json([
            'status' => true,
            'message' => 'Booking attempt recorded.',
            'data' => $attempt,
        ], 201);
    }

    // ── 8. Get dates that have available slots for a resource ──────────────

    public function availableDates(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'resource_type' => 'required|in:doctor,consultant',
            'resource_id'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $type = $request->resource_type;
        $resourceId = (int) $request->resource_id;

        $minDays = 1;
        $maxDays = 30;
        $dates = [];
        $today = Carbon::today();

        for ($i = $minDays; $i <= $maxDays; $i++) {
            $date = $today->copy()->addDays($i)->format('Y-m-d');
            $dates[] = $date;
        }

        if ($type === 'doctor') {
            $resource = Doctor::find($resourceId);
            if (!$resource) {
                return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
            }

            $availableDates = [];
            foreach ($dates as $date) {
                $slots = $this->availabilityService->getAvailableSlots($resource, $date);
                $hasAvailable = collect($slots)->contains(
                    fn ($s) => ($s['available'] ?? true) === true
                );
                if ($hasAvailable) {
                    $availableDates[] = $date;
                }
            }
        } else {
            // Consultants fall back to checking via availability service
            $resource = Consultant::find($resourceId);
            if (!$resource) {
                return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
            }

            $availableDates = [];
            foreach ($dates as $date) {
                $slots = $this->availabilityService->getAvailableSlots($resource, $date);
                $hasAvailable = collect($slots)->contains(fn($s) => $s['available'] === true);
                if ($hasAvailable) {
                    $availableDates[] = $date;
                }
            }
        }

        return response()->json([
            'status' => true,
            'data'   => $availableDates,
        ]);
    }

    // ── 9. Check single slot availability (AJAX helper for booking form) ──

    public function checkSlot(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'resource_type' => 'required|in:doctor,consultant',
            'resource_id'   => 'required|integer',
            'date'          => 'required|date_format:Y-m-d',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $resource = $request->resource_type === 'doctor'
            ? Doctor::find($request->resource_id)
            : Consultant::find($request->resource_id);

        if (!$resource) {
            return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
        }

        $available = $this->availabilityService->isSlotAvailable(
            $resource,
            $request->date,
            $request->start_time,
            $request->end_time
        );

        return response()->json([
            'status'    => true,
            'available' => $available,
        ]);
    }
}

// ── Helper function (avoids importing Carbon directly in the map closures) ──
function Carbon(mixed $value): \Carbon\Carbon
{
    return \Carbon\Carbon::parse($value);
}
