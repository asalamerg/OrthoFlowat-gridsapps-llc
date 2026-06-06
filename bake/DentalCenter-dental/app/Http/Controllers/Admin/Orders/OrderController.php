<?php

namespace App\Http\Controllers\Admin\Orders;

use App\DataTables\Admin\OrderDataTable;
use App\Http\Controllers\Controller;

use App\Models\Order;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_orders|create_orders|update_orders|delete_orders', ['only' => ['index','GetOrderCompleted']]);
         $this->middleware('permission:create_orders', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_orders', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_orders', ['only' => ['delete']]);
    }


    /**
     * List
     * @param OrderDataTable $orderDataTable
     * @return mixed
     */
    public function index(OrderDataTable $orderDataTable)
    {

        return $orderDataTable->render('admin.orders.index');

    }
    public function GetOrderCompleted(OrderDataTable $orderDataTable){
        try{
            $orders = Order::where('status','completed')->get();
            return $orderDataTable->render('admin.orders.completed')->with('orders',$orders);

        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }

    public function destroy(Order $order, $id)
    {
        DB::beginTransaction();
        try {

            $order = Order::find($id);
            // Delete order
            $order->delete();

            DB::commit();
            Alert::success(trans('orders.plural'), __('lang.deleted_successfully'));
            return redirect()->route('orders.index');

        } catch (\Throwable $th) {
            Alert::error(trans('orders.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
