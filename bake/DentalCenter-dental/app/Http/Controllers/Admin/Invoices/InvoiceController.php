<?php

namespace App\Http\Controllers\Admin\Invoices;

use App\DataTables\Admin\InvoiceDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Invoices\CreateInvoiceRequest;
use App\Http\Requests\Admin\Invoices\UpdateInvoiceRequest;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_invoices|create_invoices|update_invoices|delete_invoices', ['only' => ['index']]);
        $this->middleware('permission:create_invoices', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_invoices', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_invoices', ['only' => ['destroy']]);
    }

    public function index(InvoiceDataTable $dataTable)
    {
        return $dataTable->render('admin.invoices.index');
    }

    public function create()
    {
        return view('admin.invoices.create');
    }

    public function store(CreateInvoiceRequest $request)
    {
        try {
            DB::beginTransaction();
            Invoice::create($request->validated());
            DB::commit();
            Alert::success(trans('invoices.plural'), __('lang.added_successfully'));
            return redirect()->route('invoices.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('invoices.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $invoice = Invoice::find($id);
        if (!$invoice) {
            Alert::error(trans('invoices.plural'), __('lang.not_found'));
            return redirect()->route('invoices.index');
        }
        return view('admin.invoices.edit', compact('invoice'));
    }

    public function update($id, UpdateInvoiceRequest $request)
    {
        try {
            DB::beginTransaction();
            $invoice = Invoice::findOrFail($id);
            $invoice->update($request->validated());
            DB::commit();
            Alert::success(trans('invoices.plural'), __('lang.updated_successfully'));
            return redirect()->route('invoices.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('invoices.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $invoice = Invoice::findOrFail($id);
            $invoice->delete();
            DB::commit();
            Alert::success(trans('invoices.plural'), __('lang.deleted_successfully'));
            return redirect()->route('invoices.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('invoices.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
