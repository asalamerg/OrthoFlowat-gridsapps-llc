<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\TheamResource;
use App\Models\Theam;

class TheamController extends AppBaseController
{
    public function getAllTheams()
    {
        try {
            $theams = Theam::Status()->paginate(10);
            $theams_resources = TheamResource::collection($theams)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('theams', $theams_resources),
                __('lang.api.retrieved', ['model' => __('theams.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getTheamDetails($name)
    {
        try {
            $theam = Theam::where('name', $name)->Status()->first();
            if (empty($theam)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('theams.singular')])
                );
            }

            return $this->sendResponse(
                new TheamResource($theam),
                __('lang.api.retrieved', ['model' => __('theams.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
