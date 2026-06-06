<?php

namespace App\Http\Controllers\Admin\FollowUps;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\FollowUp;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class FollowUpController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_follow_ups|create_follow_ups|update_follow_ups|delete_follow_ups', ['only' => ['index']]);
        $this->middleware('permission:create_follow_ups', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_follow_ups', ['only' => ['edit', 'update', 'complete', 'assign']]);
        $this->middleware('permission:delete_follow_ups', ['only' => ['destroy']]);
    }

    // ── Index ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = FollowUp::with(['patient', 'appointment', 'assignedTo'])
            ->latest('due_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('due')) {
            match ($request->due) {
                'overdue'   => $query->overdue(),
                'today'     => $query->dueToday(),
                'upcoming'  => $query->where('due_date', '>', today()),
                default     => null,
            };
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('patient', fn($q) =>
                $q->where('name',  'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
            );
        }

        $followUps = $query->paginate(20)->withQueryString();

        // Summary counts for the header cards
        $stats = [
            'overdue'    => FollowUp::overdue()->count(),
            'today'      => FollowUp::dueToday()->count(),
            'pending'    => FollowUp::pending()->count(),
            'completed'  => FollowUp::where('status', FollowUp::STATUS_COMPLETED)
                                ->whereDate('completed_at', today())->count(),
        ];

        $admins  = Admin::orderBy('name')->get();
        $types   = [
            FollowUp::TYPE_POST_VISIT,
            FollowUp::TYPE_MISSED_APPOINTMENT,
            FollowUp::TYPE_PRE_APPOINTMENT,
            FollowUp::TYPE_MANUAL,
        ];
        $statuses = [
            FollowUp::STATUS_PENDING,
            FollowUp::STATUS_IN_PROGRESS,
            FollowUp::STATUS_COMPLETED,
            FollowUp::STATUS_CANCELLED,
        ];

        return view('admin.follow_ups.index', compact(
            'followUps', 'stats', 'admins', 'types', 'statuses'
        ));
    }

    // ── Create ────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('name')->get();
        $admins   = Admin::orderBy('name')->get();
        $patient  = $request->filled('patient_id')
            ? Patient::find($request->patient_id)
            : null;

        return view('admin.follow_ups.create', compact('patients', 'admins', 'patient'));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $request->validate(FollowUp::$rules);

        try {
            DB::beginTransaction();

            FollowUp::create(array_merge(
                $request->except('_token'),
                ['status' => FollowUp::STATUS_PENDING]
            ));

            DB::commit();
            Alert::success(__('Follow-Ups'), __('lang.added_successfully'));
            return redirect()->route('follow_ups.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Follow-Ups'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Edit ──────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $followUp = FollowUp::with(['patient', 'appointment'])->find($id);

        if (!$followUp) {
            Alert::error(__('Follow-Ups'), __('lang.not_found'));
            return redirect()->route('follow_ups.index');
        }

        $patients = Patient::active()->orderBy('name')->get();
        $admins   = Admin::orderBy('name')->get();

        return view('admin.follow_ups.edit', compact('followUp', 'patients', 'admins'));
    }

    // ── Update ────────────────────────────────────────────────────────────

    public function update(Request $request, $id): RedirectResponse
    {
        $followUp = FollowUp::find($id);

        if (!$followUp) {
            Alert::error(__('Follow-Ups'), __('lang.not_found'));
            return redirect()->route('follow_ups.index');
        }

        try {
            DB::beginTransaction();
            $followUp->update($request->except('_token'));
            DB::commit();
            Alert::success(__('Follow-Ups'), __('lang.updated_successfully'));
            return redirect()->route('follow_ups.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Follow-Ups'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Mark Complete ─────────────────────────────────────────────────────

    public function complete(Request $request, $id): RedirectResponse
    {
        try {
            $followUp = FollowUp::findOrFail($id);
            $followUp->complete($request->input('result'));
            Alert::success(__('Follow-Ups'), __('Follow-up marked as completed.'));
        } catch (\Exception $e) {
            Alert::error(__('Follow-Ups'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Assign to staff ───────────────────────────────────────────────────

    public function assign(Request $request, $id): RedirectResponse
    {
        $request->validate(['assigned_to' => 'required|exists:admins,id']);

        try {
            FollowUp::findOrFail($id)->update(['assigned_to' => $request->assigned_to]);
            Alert::success(__('Follow-Ups'), __('Follow-up assigned successfully.'));
        } catch (\Exception $e) {
            Alert::error(__('Follow-Ups'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Delete ────────────────────────────────────────────────────────────

    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            FollowUp::findOrFail($id)->delete();
            DB::commit();
            Alert::success(__('Follow-Ups'), __('lang.deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Follow-Ups'), $e->getMessage());
        }

        return redirect()->route('follow_ups.index');
    }
}
