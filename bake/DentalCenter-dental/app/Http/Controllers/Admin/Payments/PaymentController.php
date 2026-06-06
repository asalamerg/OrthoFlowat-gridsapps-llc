<?php

namespace App\Http\Controllers\Admin\Payments;

use App\DataTables\Admin\PaymentDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Payments\CreatePaymentRequest;
use App\Http\Requests\Admin\Payments\UpdatePaymentRequest;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_payments|create_payments|update_payments|delete_payments', ['only' => ['index']]);
        $this->middleware('permission:create_payments', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_payments', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_payments', ['only' => ['destroy']]);
    }

    public function index(PaymentDataTable $dataTable)
    {
        return $dataTable->render('admin.payments.index');
    }

    public function create()
    {
        return view('admin.payments.create');
    }

    public function store(CreatePaymentRequest $request)
    {
        try {
            DB::beginTransaction();
            Payment::create($request->validated());
            DB::commit();
            Alert::success(trans('payments.plural'), __('lang.added_successfully'));
            return redirect()->route('payments.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('payments.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $payment = Payment::find($id);
        if (!$payment) {
            Alert::error(trans('payments.plural'), __('lang.not_found'));
            return redirect()->route('payments.index');
        }
        return view('admin.payments.edit', compact('payment'));
    }

    public function update($id, UpdatePaymentRequest $request)
    {
        try {
            DB::beginTransaction();
            $payment = Payment::findOrFail($id);
            $payment->update($request->validated());
            DB::commit();
            Alert::success(trans('payments.plural'), __('lang.updated_successfully'));
            return redirect()->route('payments.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('payments.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $payment = Payment::findOrFail($id);
            $payment->delete();
            DB::commit();
            Alert::success(trans('payments.plural'), __('lang.deleted_successfully'));
            return redirect()->route('payments.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('payments.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
