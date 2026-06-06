<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\SliderResource;
use App\Models\Slider;

class SliderController extends AppBaseController
{
    public function getAllSliders()
    {
        try {


            $sliders = Slider::Active()->paginate(10);


            $sliders_resources = SliderResource::collection($sliders)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('sliders', $sliders_resources),
                __('lang.api.retrieved', ['model' => __('sliders.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getSliderDetails($id)
    {
        try {
            $slider = Slider::find($id);

            if (empty($slider)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('sliders.singular')])
                );
            }



            return $this->sendResponse(
                new SliderResource($slider),
                __('lang.api.retrieved', ['model' => __('sliders.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
