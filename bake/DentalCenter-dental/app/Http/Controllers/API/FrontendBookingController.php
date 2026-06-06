<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultant;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Services;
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
                // Must have at least one weekly schedule row or availability API returns zero slots forever.
                ->whereHas('schedules');

            if ($serviceId) {
                $query->whereHas('services', fn($q) => $q->where('services.id', $serviceId));
            }

            $resources = $query->get()->map(fn($d) => [
                'id'                   => $d->id,
                'name'                 => $d->name,
                'title'                => $d->title,
                'specialty'            => $d->specialty,
                'image'                => $d->image,
                'slug'                 => $d->slug,
                'consultation_duration' => $d->consultation_duration,
                'experience_years'     => $d->experience_years,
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
            fn($slot) => $slot['available'] === true
        ));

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
        if ($token = $request->bearerToken()) {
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
            } else {
                unset($data['patient_id']);
            }

            if ($request->filled('branch_id')) {
                $branchNote = 'OrthoFlow clinic (branch) id: ' . $request->input('branch_id');
                $data['notes'] = trim(($data['notes'] ?? '') . (empty($data['notes']) ? '' : "\n") . $branchNote);
            }

            $data[$type . '_id'] = $resource->id;
            $data['source']      = 'booking_form';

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

    // ── 7. Check single slot availability (AJAX helper for booking form) ──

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
