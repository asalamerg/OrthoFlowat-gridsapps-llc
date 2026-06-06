<?php

namespace App\Http\Controllers\Admin\DentalInvoices;

use App\Http\Controllers\Controller;
use App\Models\DentalInvoice;
use App\Services\RewardsService;
use App\Models\DentalInvoiceItem;
use App\Models\DentalPayment;
use App\Models\Patient;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DentalInvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_dental_invoices|create_dental_invoices|update_dental_invoices|delete_dental_invoices', ['only' => ['index']]);
        $this->middleware('permission:create_dental_invoices', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_dental_invoices', ['only' => ['edit', 'update', 'addPayment', 'issue', 'cancel']]);
        $this->middleware('permission:delete_dental_invoices', ['only' => ['destroy']]);
    }

    // ── Index ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = DentalInvoice::with(['patient', 'createdBy'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$s}%"))
            );
        }

        $invoices = $query->paginate(20)->withQueryString();

        // Revenue summary
        $summary = [
            'total_issued'  => DentalInvoice::whereIn('status', ['issued', 'partially_paid', 'paid'])->sum('total'),
            'total_paid'    => DentalInvoice::whereIn('status', ['issued', 'partially_paid', 'paid'])->sum('paid_amount'),
            'total_pending' => DentalInvoice::whereIn('status', ['issued', 'partially_paid'])->sum(DB::raw('total - paid_amount')),
        ];

        $patients = Patient::active()->orderBy('name')->get();
        $statuses = [
            DentalInvoice::STATUS_DRAFT,
            DentalInvoice::STATUS_ISSUED,
            DentalInvoice::STATUS_PARTIALLY_PAID,
            DentalInvoice::STATUS_PAID,
            DentalInvoice::STATUS_CANCELLED,
        ];

        return view('admin.dental_invoices.index', compact('invoices', 'summary', 'patients', 'statuses'));
    }

    // ── Show ──────────────────────────────────────────────────────────────

    public function show($id)
    {
        $invoice = DentalInvoice::with([
            'patient',
            'appointment.doctor',
            'items.service',
            'payments.receivedBy',
            'createdBy',
        ])->find($id);

        if (!$invoice) {
            Alert::error(__('Invoices'), __('lang.not_found'));
            return redirect()->route('dental_invoices.index');
        }

        $services     = Services::status()->with('translations')->get();
        $paymentMethods = DentalPayment::METHODS;

        return view('admin.dental_invoices.show', compact('invoice', 'services', 'paymentMethods'));
    }

    // ── Create ────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('name')->get();
        $services = Services::status()->with('translations')->get();
        $patient  = $request->filled('patient_id')
            ? Patient::find($request->patient_id)
            : null;

        return view('admin.dental_invoices.create', compact('patients', 'services', 'patient'));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'currency'   => 'required|string|max:10',
            'items'      => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'items.*.quantity'    => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $invoice = DentalInvoice::create([
                'patient_id'      => $request->patient_id,
                'appointment_id'  => $request->appointment_id,
                'currency'        => $request->currency ?? 'ILS',
                'discount_amount' => $request->discount_amount ?? 0,
                'tax_amount'      => $request->tax_amount ?? 0,
                'due_date'        => $request->due_date,
                'notes'           => $request->notes,
                'status'          => DentalInvoice::STATUS_DRAFT,
                'subtotal'        => 0,
                'total'           => 0,
                'created_by'      => auth('admin')->id(),
            ]);

            // Create line items — model will auto-calculate totals and trigger recalculate
            foreach ($request->items as $item) {
                DentalInvoiceItem::create([
                    'dental_invoice_id' => $invoice->id,
                    'service_id'        => $item['service_id'] ?? null,
                    'description'       => $item['description'],
                    'quantity'          => $item['quantity'] ?? 1,
                    'unit_price'        => $item['unit_price'],
                    'discount'          => $item['discount'] ?? 0,
                    'total'             => 0, // auto-calculated in model
                ]);
            }

            DB::commit();
            Alert::success(__('Invoices'), __('lang.added_successfully'));
            return redirect()->route('dental_invoices.show', $invoice->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Invoices'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Edit ──────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $invoice = DentalInvoice::with(['patient', 'items.service'])->find($id);

        if (!$invoice || $invoice->status === DentalInvoice::STATUS_PAID) {
            Alert::error(__('Invoices'), $invoice
                ? __('Paid invoices cannot be edited.')
                : __('lang.not_found'));
            return redirect()->route('dental_invoices.index');
        }

        $patients = Patient::active()->orderBy('name')->get();
        $services = Services::status()->with('translations')->get();

        return view('admin.dental_invoices.edit', compact('invoice', 'patients', 'services'));
    }

    // ── Update ────────────────────────────────────────────────────────────

    public function update(Request $request, $id): RedirectResponse
    {
        $invoice = DentalInvoice::find($id);

        if (!$invoice) {
            Alert::error(__('Invoices'), __('lang.not_found'));
            return redirect()->route('dental_invoices.index');
        }

        try {
            DB::beginTransaction();

            $invoice->update($request->only([
                'discount_amount', 'tax_amount', 'due_date', 'notes', 'currency',
            ]));

            // Replace line items if provided
            if ($request->filled('items')) {
                $invoice->items()->delete();
                foreach ($request->items as $item) {
                    DentalInvoiceItem::create([
                        'dental_invoice_id' => $invoice->id,
                        'service_id'        => $item['service_id'] ?? null,
                        'description'       => $item['description'],
                        'quantity'          => $item['quantity'] ?? 1,
                        'unit_price'        => $item['unit_price'],
                        'discount'          => $item['discount'] ?? 0,
                        'total'             => 0,
                    ]);
                }
            }

            DB::commit();
            Alert::success(__('Invoices'), __('lang.updated_successfully'));
            return redirect()->route('dental_invoices.show', $invoice->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Invoices'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ── Record payment ────────────────────────────────────────────────────

    public function addPayment(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'amount'       => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'method'       => 'required|in:' . implode(',', DentalPayment::METHODS),
            'reference'    => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $invoice = DentalInvoice::findOrFail($id);

            DentalPayment::create([
                'dental_invoice_id' => $invoice->id,
                'amount'            => $request->amount,
                'payment_date'      => $request->payment_date,
                'method'            => $request->method,
                'reference'         => $request->reference,
                'notes'             => $request->notes,
                'received_by'       => auth('admin')->id(),
            ]);
            // syncStatus() is called automatically via model booted()

            DB::commit();
            Alert::success(__('Invoices'), __('Payment recorded successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Invoices'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Issue draft invoice ───────────────────────────────────────────────

    public function issue($id): RedirectResponse
    {
        try {
            $invoice = DentalInvoice::findOrFail($id);
            $invoice->update(['status' => DentalInvoice::STATUS_ISSUED]);
            Alert::success(__('Invoices'), __('Invoice issued successfully.'));
        } catch (\Exception $e) {
            Alert::error(__('Invoices'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── Cancel invoice ────────────────────────────────────────────────────

    public function cancel($id): RedirectResponse
    {
        try {
            $invoice = DentalInvoice::findOrFail($id);
            $invoice->update(['status' => DentalInvoice::STATUS_CANCELLED]);
            Alert::success(__('Invoices'), __('Invoice cancelled.'));
        } catch (\Exception $e) {
            Alert::error(__('Invoices'), $e->getMessage());
        }

        return redirect()->back();
    }

    // ── PDF export ────────────────────────────────────────────────────────

    public function pdf($id)
    {
        $invoice = DentalInvoice::with([
            'patient',
            'items.service',
            'payments',
        ])->findOrFail($id);

        $pdf = app('dompdf.wrapper')
            ->loadView('admin.dental_invoices.pdf', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    // ── Delete ────────────────────────────────────────────────────────────


    // ── Redeem patient points as invoice discount ──────────────────────────
    public function redeemPoints(Request $request, $id, RewardsService $rewards): RedirectResponse
    {
        $request->validate([
            'points_to_redeem' => 'required|integer|min:1',
        ]);

        $invoice = DentalInvoice::with('patient')->findOrFail($id);
        $patient = $invoice->patient;

        if (!$patient) {
            Alert::error(__('Rewards'), __('No patient linked to this invoice.'));
            return redirect()->back();
        }

        $result = $rewards->redeemPointsForInvoice(
            $patient,
            $invoice,
            (int) $request->points_to_redeem
        );

        if ($result['success']) {
            Alert::success(
                __('Rewards'),
                __(':msg Patient now has :pts pts remaining.', [
                    'msg' => $result['message'],
                    'pts' => $patient->fresh()->total_points,
                ])
            );
        } else {
            Alert::error(__('Rewards'), $result['message']);
        }

        return redirect()->route('dental_invoices.show', $id);
    }

    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $invoice = DentalInvoice::findOrFail($id);

            if ($invoice->status === DentalInvoice::STATUS_PAID) {
                Alert::error(__('Invoices'), __('Paid invoices cannot be deleted.'));
                return redirect()->back();
            }

            $invoice->delete(); // soft delete
            DB::commit();
            Alert::success(__('Invoices'), __('lang.deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('Invoices'), $e->getMessage());
        }

        return redirect()->route('dental_invoices.index');
    }
}
