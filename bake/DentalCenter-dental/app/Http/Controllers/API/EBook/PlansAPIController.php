<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\CountryResource;
use App\Http\Resources\EBook\PlanResource;
use App\Models\EBook\Country;
use Rinvex\Subscriptions\Models\Plan;


class PlansAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $plans = Plan::withCount(['subscriptions'])
                ->with(['features'])
                ->where('is_active', true)
                ->orderby('id', 'asc')->paginate(env('BACKEND_PAGINATION'));
            $plans_resources = PlanResource::collection($plans)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('plans', $plans_resources),
                __('lang.api.retrieved', ['model' => __('plans.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  Plan $plan */
            $plan = Plan::withCount(['subscriptions'])->with(['features'])->find($id);

            if (empty($plan)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('plans.singular')])
                );
            }
            return $this->sendResponse(
                new PlanResource($plan),
                __('lang.api.retrieved', ['model' => __('plans.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
