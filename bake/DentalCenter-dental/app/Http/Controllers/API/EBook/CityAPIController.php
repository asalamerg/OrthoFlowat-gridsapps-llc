<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\CityResource;
use App\Http\Resources\EBook\CountryResource;
use App\Models\EBook\City;


class CityAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $cities = City::with('country')->paginate(10);
            $cities_resources = CityResource::collection($cities)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('cities', $cities_resources),
                __('lang.api.retrieved', ['model' => __('cities.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  City $city */
            $city = City::with('country')->find($id);

            if (empty($city)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('cities.singular')])
                );
            }
            return $this->sendResponse(
                new CityResource($city),
                __('lang.api.retrieved', ['model' => __('cities.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
