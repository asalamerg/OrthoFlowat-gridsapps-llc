<?php

namespace App\Http\Controllers\Admin\DoctorVacations;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorVacation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DoctorVacationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_doctors|update_doctors');
    }

    // ── List all vacations (per doctor) ───────────────────────────────────

    public function index(Request $request)
    {
        $query = DoctorVacation::with('doctor')
            ->orderBy('vacation_date', 'desc');

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('from')) {
            $query->where('vacation_date', '>=', $request->from);
        }

        $vacations = $query->paginate(20)->withQueryString();
        $doctors   = Doctor::active()->with('translations')->get();

        return view('admin.doctor_vacations.index', compact('vacations', 'doctors'));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $request->validate(DoctorVacation::$rules);

        try {
            DB::beginTransaction();

            // Check for duplicate before inserting
            $exists = DoctorVacation::where('doctor_id', $request->doctor_id)
                ->where('vacation_date', $request->vacation_date)
                ->exists();

            if ($exists) {
                Alert::error(__('Vacations'), __('A vacation entry already exists for this doctor on this date.'));
                return redirect()->back();
            }

            DoctorVacation::create($request->except('_token'));
            DB::commit();
            Alert::success(__('Vacations'), __('Vacation day added successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Vacations'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Delete single vacation ────────────────────────────────────────────

    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            DoctorVacation::findOrFail($id)->delete();
            DB::commit();
            Alert::success(__('Vacations'), __('lang.deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Vacations'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Get vacations for a doctor (AJAX — used by booking calendar) ──────

    public function forDoctor(Request $request, $doctorId)
    {
        $vacations = DoctorVacation::where('doctor_id', $doctorId)
            ->where('vacation_date', '>=', now()->toDateString())
            ->orderBy('vacation_date')
            ->get()
            ->map(fn($v) => [
                'date'       => $v->vacation_date->format('Y-m-d'),
                'full_day'   => $v->isFullDay(),
                'start_time' => $v->start_time,
                'end_time'   => $v->end_time,
                'reason'     => $v->reason,
            ]);

        return response()->json($vacations);
    }
}
