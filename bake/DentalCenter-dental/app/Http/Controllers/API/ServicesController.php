<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ServicesResource;
use App\Models\Services;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ServicesController extends AppBaseController
{
    public function getAllServices(){
        try{

            $services = Services::with('category')->paginate(10);
            $services_resources = ServicesResource::collection($services)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('services', $services_resources),
                __('lang.api.retrieved', ['model' => __('services.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getServicesDetails($id){
        try{
            $service = Services::with(['tags','category'])->find($id);

            if (empty($service)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('services.singular')])
                );
            }
            return $this->sendResponse(
                new ServicesResource($service),
                __('lang.api.retrieved', ['model' => __('services.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
