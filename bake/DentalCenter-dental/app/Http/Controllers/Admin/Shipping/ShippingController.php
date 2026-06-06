<?php

namespace App\Http\Controllers\Admin\Shipping;

use App\DataTables\Admin\ShippingDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Shipping\CreateShippingRequest;
use App\Http\Requests\Admin\Shipping\UpdateShippingRequest;
use App\Models\Shipping;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ShippingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_shippings|create_shippings|update_shippings|delete_shippings', ['only' => ['index']]);
         $this->middleware('permission:create_shippings', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_shippings', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_shippings', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ShippingDataTable $shippingDataTable
     * @return mixed
     */
    public function index(ShippingDataTable $shippingDataTable)
    {

        return $shippingDataTable->render('admin.shippings.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.shippings.create');
    }

    /**
     * Store
     * @param CreateShippingRequest $request
     * @return RedirectResponse
     */
    public function store(CreateShippingRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $shipping = Shipping::create($request_data);
            Alert::success(trans('shippings.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('shippings.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Shipping $Shipping */
        $shipping = Shipping::find($id);


        if (empty($shipping)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('shippings.index'));
        }
        return view('admin.shippings.edit', compact('shipping'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateshippingRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateShippingRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Shipping $Shipping */
            $shipping = Shipping::find($id);

            if (empty($shipping)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $shipping->fill($request_data);
            $shipping->save();

            Alert::success(trans('shippings.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('shippings.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Shipping
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $shipping = Shipping::find($id);
            // Delete shipping
            $shipping->delete();

            DB::commit();
            Alert::success(trans('shippings.plural'), __('lang.deleted_successfully'));
            return redirect()->route('shippings.index');

        } catch (\Throwable $th) {
            Alert::error(trans('shippings.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
