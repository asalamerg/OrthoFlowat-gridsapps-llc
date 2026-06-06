<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\CountryResource;
use App\Models\EBook\Country;


class CountryAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $countries = Country::with('cities')->paginate(10);
            $countries_resources = CountryResource::collection($countries)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('countries', $countries_resources),
                __('lang.api.retrieved', ['model' => __('countries.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  Country $country */
            $country = Country::with('cities')->find($id);

            if (empty($country)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('countries.singular')])
                );
            }
            return $this->sendResponse(
                new CountryResource($country),
                __('lang.api.retrieved', ['model' => __('countries.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
