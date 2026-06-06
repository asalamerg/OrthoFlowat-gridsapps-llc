<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\CharityResource;
use App\Models\Charity;
use Illuminate\Http\Request;

class CharityController extends AppBaseController
{
    public function index(){
        try{
            $charities = Charity::paginate(10);
            $charities_resources= CharityResource::collection($charities)->response()->getData(true);;

            return $this->sendResponse(
                $this->formatDataAPI('charities', $charities_resources),
                __('lang.api.retrieved', ['model' => __('charities.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function show($id){
        try{

            /** @var  Charity $charity */
            $charity = Charity::find($id);

            if (empty($charity)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('charities.singular')])
                );
            }
            return $this->sendResponse(
                new CharityResource($charity),
                __('lang.api.retrieved', ['model' => __('charities.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
