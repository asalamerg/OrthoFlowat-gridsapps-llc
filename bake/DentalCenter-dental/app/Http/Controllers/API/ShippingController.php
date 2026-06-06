<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ShippingResource;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends AppBaseController
{
    public function getAllShipping()
    {
        try {
            $AllShipping = Shipping::paginate(10);
            $shipping_resources = ShippingResource::collection($AllShipping)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('shipping', $shipping_resources),
                __('lang.api.retrieved', ['model' => __('shipping.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getShippingDetails($id)
    {
        try {
            $shipping = Shipping::find($id);

            if (empty($shipping)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('shipping.singular')])
                );
            }

            return $this->sendResponse(
                new ShippingResource($shipping),
                __('lang.api.retrieved', ['model' => __('shipping.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
