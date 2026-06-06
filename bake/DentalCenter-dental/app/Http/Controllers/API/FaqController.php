<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\FaqsResource;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends AppBaseController
{
    public function getAllFaqs(){
        try{
            $fags_resources= FaqsResource::collection(Faq::with('category')->paginate(10))->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('fags', $fags_resources),
                __('lang.api.retrieved', ['model' => __('fags.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getFaqDetails($id){
        try{
            $faq = Faq::find($id);

            if (empty($faq)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('faqs.singular')])
                );
            }
            return $this->sendResponse(
                new FaqsResource($faq),
                __('lang.api.retrieved', ['model' => __('faqs.singular')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }
}
