<?php

namespace App\Http\Controllers\API\Jobs;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\JobCategoryResource;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class CategoryController extends AppBaseController
{
    public function getAllJobCategories()
    {
        try {
            $categories = JobCategory::withCount('jobs')->paginate(10);

            $categories_resources = JobCategoryResource::collection($categories)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getJobCategoryDetails($id)
    {
        try {
            $category = JobCategory::with('jobs')->withCount('jobs')->find($id);
            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new JobCategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
