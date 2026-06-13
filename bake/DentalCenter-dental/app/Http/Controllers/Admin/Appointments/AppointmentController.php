<?php

namespace App\Http\Controllers\Admin\Appointments;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Services;
use App\Models\Consultant;
use App\Models\FollowUp;
use App\Services\RewardsService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class AppointmentController extends Controller
{
    public function __construct(private RewardsService $rewardsService)
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_appointments|create_appointments|update_appointments|delete_appointments', ['only' => ['index', 'calendar']]);
        $this->middleware('permission:create_appointments', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_appointments', ['only' => ['edit', 'update', 'updateStatus', 'complete', 'noShow', 'confirm', 'cancel']]);
        $this->middleware('permission:delete_appointments', ['only' => ['destroy']]);
    }

    // ── List ──────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Appointment::with(['doctor', 'patient', 'relatedService'])
            ->orderByDesc('date')
            ->orderByDesc('start_time');

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('client_phone', 'like', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$search}%")
                                                       ->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        $appointments = $query->paginate(20)->withQueryString();
        $doctors      = Doctor::active()->with('translations')->get();
        $statuses     = Appointment::STATUSES;

        return view('admin.appointments.index', compact('appointments', 'doctors', 'statuses'));
    }

    // ── Calendar JSON (FullCalendar) ──────────────────────────────────────

    public function calendar(Request $request)
    {
        // Return JSON when requested by FullCalendar (AJAX)
        if ($request->ajax() || $request->wantsJson()) {
            $start = $request->get('start', now()->startOfMonth());
            $end   = $request->get('end', now()->endOfMonth());

            $appointments = Appointment::with(['doctor', 'patient'])
                ->whereDate('date', '>=', $start)
                ->whereDate('date', '<=', $end)
                ->when($request->filled('doctor_id'), fn($q) => $q->where('doctor_id', $request->doctor_id))
                ->get()
                ->map(function (Appointment $appt) {
                    $color = match ($appt->status) {
                        'pending'     => '#f59e0b',
                        'confirmed'   => '#3b82f6',
                        'completed'   => '#22c55e',
                        'cancelled'   => '#ef4444',
                        'no_show'     => '#94a3b8',
                        'rescheduled' => '#8b5cf6',
                        default       => '#6b7280',
                    };
                    return [
                        'id'    => $appt->id,
                        'title' => ($appt->patient?->name ?? $appt->client_name ?? 'Patient')
                                 . ' — ' . ($appt->doctor?->name ?? ''),
                        'start' => $appt->date->format('Y-m-d') . 'T' . $appt->start_time,
                        'end'   => $appt->date->format('Y-m-d') . 'T' . $appt->end_time,
                        'color' => $color,
                        'url'   => route('appointments.edit', $appt->id),
                        'extendedProps' => [
                            'status'  => $appt->status,
                            'patient' => $appt->patient?->name ?? $appt->client_name,
                            'doctor'  => $appt->doctor?->name,
                            'phone'   => $appt->patient?->phone ?? $appt->client_phone,
                        ],
                    ];
                });

            return response()->json($appointments);
        }

        // HTML calendar view
        $doctors = Doctor::active()->with('translations')->get();
        return view('admin.appointments.calendar', compact('doctors'));
    }

    // ── Create ────────────────────────────────────────────────────────────

    public function create()
    {
        $doctors     = Doctor::active()->bookable()->with('translations')->get();
        $patients    = Patient::active()->orderBy('name')->get();
        $services    = Services::status()->with('translations')->get();
        $consultants = Consultant::status()->get();
        $statuses    = Appointment::STATUSES;

        return view('admin.appointments.create', compact(
            'doctors', 'patients', 'services', 'consultants', 'statuses'
        ));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date'               => 'required|date',
            'start_time'         => 'required',
            'end_time'           => 'nullable',
            'doctor_id'          => 'nullable|exists:doctors,id',
            'patient_id'         => 'nullable|exists:patients,id',
            'related_service_id' => 'nullable|exists:services,id',
            'consultant_id'      => 'nullable|exists:consultants,id',
            'status'             => 'required|in:' . implode(',', Appointment::STATUSES),
            'source'             => 'nullable|string|max:100',
            'meeting_link'       => 'nullable|url|max:500',
            'notes'              => 'nullable|string|max:2000',
            'client_name'        => 'nullable|string|max:255',
            'client_email'       => 'nullable|email|max:255',
            'client_phone'       => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $data = $validated;

            // Auto-calculate end_time from doctor's consultation_duration if missing
            if (empty($data['end_time']) && !empty($data['start_time']) && !empty($data['doctor_id'])) {
                $doctor = Doctor::find($data['doctor_id']);
                $duration = $doctor?->consultation_duration ?? 30;
                $data['end_time'] = date('H:i', strtotime($data['start_time']) + $duration * 60);
            }

            Appointment::create($data);

            DB::commit();
            Alert::success(__('Appointments'), __('lang.added_successfully'));
            return redirect()->route('appointments.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Appointments'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Edit ──────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $appointment = Appointment::with(['doctor', 'patient', 'relatedService', 'followUps'])->find($id);

        if (!$appointment) {
            Alert::error(__('Appointments'), __('lang.not_found'));
            return redirect()->route('appointments.index');
        }

        $doctors     = Doctor::active()->with('translations')->get();
        $patients    = Patient::active()->orderBy('name')->get();
        $services    = Services::status()->with('translations')->get();
        $consultants = Consultant::status()->get();
        $statuses    = Appointment::STATUSES;

        return view('admin.appointments.edit', compact(
            'appointment', 'doctors', 'patients', 'services', 'consultants', 'statuses'
        ));
    }

    // ── Update ────────────────────────────────────────────────────────────

    public function update(Request $request, $id): RedirectResponse
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            Alert::error(__('Appointments'), __('lang.not_found'));
            return redirect()->route('appointments.index');
        }

        $validated = $request->validate([
            'date'               => 'required|date',
            'start_time'         => 'required',
            'end_time'           => 'nullable',
            'doctor_id'          => 'nullable|exists:doctors,id',
            'patient_id'         => 'nullable|exists:patients,id',
            'related_service_id' => 'nullable|exists:services,id',
            'consultant_id'      => 'nullable|exists:consultants,id',
            'status'             => 'required|in:' . implode(',', Appointment::STATUSES),
            'source'             => 'nullable|string|max:100',
            'meeting_link'       => 'nullable|url|max:500',
            'notes'              => 'nullable|string|max:2000',
            'client_name'        => 'nullable|string|max:255',
            'client_email'       => 'nullable|email|max:255',
            'client_phone'       => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();
            $appointment->update($validated);
            DB::commit();
            Alert::success(__('Appointments'), __('lang.updated_successfully'));
            return redirect()->route('appointments.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Appointments'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Status quick-actions ──────────────────────────────────────────────

    /** Mark appointment as Completed + auto-create follow-up */
    public function complete($id): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $appointment = Appointment::findOrFail($id);
            $appointment->markCompleted();

            // Auto-create a post-visit follow-up task
            FollowUp::createForCompletedAppointment($appointment);

            // Auto-award reward points to patient
            $this->rewardsService->earnForCompletedAppointment($appointment);

            DB::commit();
            Alert::success(__('Appointments'), __('Appointment marked as completed. Follow-up task created.'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Appointments'), $e->getMessage());
        }

        return redirect()->back();
    }

    /** Mark appointment as No Show + auto-create follow-up */
    public function noShow($id): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $appointment = Appointment::findOrFail($id);
            $appointment->markNoShow();

            // Auto-create a missed-appointment follow-up task
            FollowUp::createForNoShow($appointment);

            DB::commit();
            Alert::success(__('Appointments'), __('Appointment marked as no-show. Follow-up task created.'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Appointments'), $e->getMessage());
        }

        return redirect()->back();
    }

    /** Confirm a pending appointment */
    public function confirm($id): RedirectResponse
    {
        try {
            Appointment::findOrFail($id)->markConfirmed();
            Alert::success(__('Appointments'), __('Appointment confirmed.'));
        } catch (\Exception $e) {
            Alert::error(__('Appointments'), $e->getMessage());
        }

        return redirect()->back();
    }

    /** Cancel an appointment */
    public function cancel($id): RedirectResponse
    {
        try {
            Appointment::findOrFail($id)->markCancelled();
            Alert::success(__('Appointments'), __('Appointment cancelled.'));
        } catch (\Exception $e) {
            Alert::error(__('Appointments'), $e->getMessage());
        }

        return redirect()->back();
    }

    /** Generic status update via AJAX (used by calendar drag-and-drop) */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Appointment::STATUSES),
        ]);

        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => $request->status]);

            return response()->json(['success' => true, 'status' => $request->status]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // ── Delete ────────────────────────────────────────────────────────────

    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            Appointment::findOrFail($id)->delete(); // soft delete
            DB::commit();
            Alert::success(__('Appointments'), __('lang.deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Appointments'), $e->getMessage());
        }

        return redirect()->route('appointments.index');
    }
}
