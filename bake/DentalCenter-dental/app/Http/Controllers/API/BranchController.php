<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\BranchResource;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends AppBaseController
{
    public function index(){
        try{
            $branches = Branch::paginate(10);
            $branches_resources= BranchResource::collection($branches)->response()->getData(true);;

            return $this->sendResponse(
                $this->formatDataAPI('branches', $branches_resources),
                __('lang.api.retrieved', ['model' => __('branches.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function show($id){
        try{

            /** @var  Branch $branch */
            $branch = Branch::find($id);

            if (empty($branch)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('branches.singular')])
                );
            }
            return $this->sendResponse(
                new BranchResource($branch),
                __('lang.api.retrieved', ['model' => __('branches.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
