<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BeforeAfterResource;
use App\Models\BeforeAfter;


class BeforeAfterController extends AppBaseController
{
    public function getAllBeforeAfters()
    {
        try {
            $query = BeforeAfter::visible()->ordered()->with(['service', 'doctor', 'tags']);

            if (request()->has('service_id')) {
                $query->where('service_id', request('service_id'));
            }

            if (request()->has('doctor_id')) {
                $query->where('doctor_id', request('doctor_id'));
            }

            if (request()->has('tag')) {
                $query->withAnyTags([request('tag')]);
            }

            if (request()->has('featured')) {
                $query->where('sort_order', '>', 0);
            }

            $beforeAfters = $query->paginate(10);
            $beforeAfters_resources = BeforeAfterResource::collection($beforeAfters)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('before_afters', $beforeAfters_resources),
                __('lang.api.retrieved', ['model' => __('before_afters.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getFeaturedCases()
    {
        try {
            $cases = BeforeAfter::visible()->ordered()->where('sort_order', '>', 0)->with(['service', 'doctor', 'tags'])->take(6)->get();
            
            return $this->sendResponse(
                BeforeAfterResource::collection($cases),
                __('lang.api.retrieved', ['model' => __('before_afters.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getBeforeAfterDetails($id)
    {
        try {
            /** @var  BeforeAfter $beforeAfter */
            $beforeAfter = BeforeAfter::visible()->with(['service', 'doctor', 'tags'])->find($id);

            if (empty($beforeAfter)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('before_afters.singular')])
                );
            }
            return $this->sendResponse(
                new BeforeAfterResource($beforeAfter),
                __('lang.api.retrieved', ['model' => __('before_afters.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
