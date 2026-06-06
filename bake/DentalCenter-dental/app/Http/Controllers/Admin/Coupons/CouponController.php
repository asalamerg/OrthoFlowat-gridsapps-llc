<?php

namespace App\Http\Controllers\Admin\Coupons;

use App\DataTables\Admin\CouponDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Coupons\CreateCouponRequest;
use App\Http\Requests\Admin\Coupons\UpdateCouponRequest;
use App\Models\Coupon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CouponController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_coupons|create_coupons|update_coupons|delete_coupons', ['only' => ['index']]);
         $this->middleware('permission:create_coupons', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_coupons', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_coupons', ['only' => ['delete']]);
    }


    /**
     * List
     * @param CouponDataTable $couponDataTable
     * @return mixed
     */
    public function index(CouponDataTable $couponDataTable)
    {

        return $couponDataTable->render('admin.coupons.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.coupons.create');
    }

    /**
     * Store
     * @param CreateCouponRequest $request
     * @return RedirectResponse
     */
    public function store(CreateCouponRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');
            $request_data['order'] = 0;


            // Store Data
            $coupon = Coupon::create($request_data);
            Alert::success(trans('coupons.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('coupons.plural'), $exception->getMessage());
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
        /** @var Coupon $Coupon */
        $coupon = Coupon::find($id);


        if (empty($coupon)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('coupons.index'));
        }
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateCouponRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCouponRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Coupon $Coupon */
            $coupon = Coupon::find($id);

            if (empty($coupon)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $coupon->fill($request_data);
            $coupon->save();

            Alert::success(trans('coupons.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('coupons.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Coupon
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $coupon = Coupon::find($id);
            // Delete coupon
            $coupon->delete();

            DB::commit();
            Alert::success(trans('coupons.plural'), __('lang.deleted_successfully'));
            return redirect()->route('coupons.index');

        } catch (\Throwable $th) {
            Alert::error(trans('coupons.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
