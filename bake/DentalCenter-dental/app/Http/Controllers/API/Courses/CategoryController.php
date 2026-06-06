<?php

namespace App\Http\Controllers\API\Courses;

use App\Http\Controllers\AppBaseController;
use App\Models\CourseCategory;

class CategoryController extends AppBaseController
{
    public function getAllCoursesCategories()
    {
        try {
            $categories = CourseCategory::paginate(10);
            $categories_resources = \App\Http\Resources\CourseCategory::collection($categories)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getAllCourseCategoryDetails($id)
    {
        try {
            $category = CourseCategory::find($id);
            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new CourseCategory($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
