<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\CouponsResource;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends AppBaseController
{
    public function getAllCoupons()
    {
        try {
            $coupons = Coupon::Status()->paginate(10);
            $coupons_resources = CouponsResource::collection($coupons)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('coupons', $coupons_resources),
                __('lang.api.retrieved', ['model' => __('coupons.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getCouponDetails($id)
    {
        try {
            $coupon = Coupon::where('id', $id)->Status()->first();
            if (empty($coupon)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('coupons.singular')])
                );
            }

            return $this->sendResponse(
                new CouponsResource($coupon),
                __('lang.api.retrieved', ['model' => __('coupons.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
