<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\EventCategoryResource;
use App\Models\EventCategory;
use Illuminate\Http\Request;

class EventCategoryController extends AppBaseController
{
    public function getAllEventsCategories()
    {
        try {
            $categories = EventCategory::paginate(10);
            $categories_resources = EventCategoryResource::collection($categories)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getAllEventCategoryDetails($id)
    {
        try {
            $category = EventCategory::find($id);
            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new EventCategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
