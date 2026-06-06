<?php

namespace App\Http\Controllers\Admin\Leads;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_leads|create_leads|update_leads|delete_leads', ['only' => ['index', 'kanban']]);
        $this->middleware('permission:create_leads', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_leads', ['only' => ['edit', 'update', 'updateStatus', 'addNote']]);
        $this->middleware('permission:delete_leads', ['only' => ['destroy']]);
    }

    // ── List (table view) ────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Lead::with(['assignedTo', 'convertedPatient'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('name',  'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
            );
        }

        $leads    = $query->paginate(20)->withQueryString();
        $admins   = Admin::orderBy('name')->get();
        $statuses = Lead::STATUSES;
        $sources  = Lead::SOURCES;

        return view('admin.leads.index', compact('leads', 'admins', 'statuses', 'sources'));
    }

    // ── Kanban board view ─────────────────────────────────────────────────

    public function kanban(Request $request)
    {
        $columns = [];
        foreach (Lead::STATUSES as $status) {
            $columns[$status] = Lead::with(['assignedTo'])
                ->where('status', $status)
                ->latest()
                ->get();
        }

        $admins  = Admin::orderBy('name')->get();
        $sources = Lead::SOURCES;

        return view('admin.leads.kanban', compact('columns', 'admins', 'sources'));
    }

    // ── Show detail ───────────────────────────────────────────────────────

    public function show($id)
    {
        $lead = Lead::with([
            'assignedTo',
            'convertedPatient',
            'notes.admin',
        ])->find($id);

        if (!$lead) {
            Alert::error(__('Leads'), __('lang.not_found'));
            return redirect()->route('leads.index');
        }

        $admins   = Admin::orderBy('name')->get();
        $statuses = Lead::STATUSES;

        return view('admin.leads.show', compact('lead', 'admins', 'statuses'));
    }

    // ── Create ────────────────────────────────────────────────────────────

    public function create()
    {
        $admins   = Admin::orderBy('name')->get();
        $services = Services::status()->with('translations')->get();
        $statuses = Lead::STATUSES;
        $sources  = Lead::SOURCES;

        return view('admin.leads.create', compact('admins', 'services', 'statuses', 'sources'));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $request->validate(Lead::$rules);

        try {
            DB::beginTransaction();
            Lead::create($request->except('_token'));
            DB::commit();
            Alert::success(__('Leads'), __('lang.added_successfully'));
            return redirect()->route('leads.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Leads'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Edit ──────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $lead = Lead::find($id);

        if (!$lead) {
            Alert::error(__('Leads'), __('lang.not_found'));
            return redirect()->route('leads.index');
        }

        $admins   = Admin::orderBy('name')->get();
        $services = Services::status()->with('translations')->get();
        $statuses = Lead::STATUSES;
        $sources  = Lead::SOURCES;

        return view('admin.leads.edit', compact('lead', 'admins', 'services', 'statuses', 'sources'));
    }

    // ── Update ────────────────────────────────────────────────────────────

    public function update(Request $request, $id): RedirectResponse
    {
        $lead = Lead::find($id);

        if (!$lead) {
            Alert::error(__('Leads'), __('lang.not_found'));
            return redirect()->route('leads.index');
        }

        $rules = Lead::$rules;
        $rules['email'] = 'nullable|email|max:255'; // relax unique on update
        $request->validate($rules);

        try {
            DB::beginTransaction();
            $lead->update($request->except('_token'));
            DB::commit();
            Alert::success(__('Leads'), __('lang.updated_successfully'));
            return redirect()->route('leads.show', $lead->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Leads'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Update status (AJAX — used by Kanban drag-and-drop) ───────────────

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Lead::STATUSES),
        ]);

        try {
            $lead = Lead::findOrFail($id);
            $lead->update(['status' => $request->status]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // ── Add note ──────────────────────────────────────────────────────────

    public function addNote(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'note'         => 'required|string',
            'action_taken' => 'nullable|string|max:100',
        ]);

        try {
            DB::beginTransaction();

            LeadNote::create([
                'lead_id'      => $id,
                'admin_id'     => auth('admin')->id(),
                'note'         => $request->note,
                'action_taken' => $request->action_taken,
            ]);

            // Optionally update lead status when note is added
            if ($request->filled('update_status')) {
                Lead::findOrFail($id)->update(['status' => $request->update_status]);
            }

            DB::commit();
            Alert::success(__('Leads'), __('Note added successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Leads'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Assign to staff ───────────────────────────────────────────────────

    public function assign(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'assigned_to' => 'required|exists:admins,id',
        ]);

        try {
            Lead::findOrFail($id)->update(['assigned_to' => $request->assigned_to]);
            Alert::success(__('Leads'), __('Lead assigned successfully.'));
        } catch (\Exception $e) {
            Alert::error(__('Leads'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Convert to Patient ────────────────────────────────────────────────

    public function convert(Request $request, $id): RedirectResponse
    {
        $lead = Lead::find($id);

        if (!$lead) {
            Alert::error(__('Leads'), __('lang.not_found'));
            return redirect()->route('leads.index');
        }

        if ($lead->isConverted()) {
            Alert::error(__('Leads'), __('This lead is already converted.'));
            return redirect()->back();
        }

        try {
            DB::beginTransaction();

            $patient = $lead->convertToPatient([
                'status' => 'active',
            ]);

            DB::commit();
            Alert::success(__('Leads'), __('Lead successfully converted to patient.'));
            return redirect()->route('patients.edit', $patient->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Leads'), $e->getMessage());
            return redirect()->back();
        }
    }

    // ── Delete ────────────────────────────────────────────────────────────

    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            Lead::findOrFail($id)->delete();
            DB::commit();
            Alert::success(__('Leads'), __('lang.deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Leads'), $e->getMessage());
        }

        return redirect()->route('leads.index');
    }
}
