<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\LearningEnglish\CategoryResource;
use App\Models\MainLesson;


class CategoryAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $categories = MainLesson::withStudentCount()->paginate(request('limit', 15));
            $categories_resources = CategoryResource::collection($categories)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  MainLesson $category */
            $category = MainLesson::withStudentCount()->with('lesson_contents')->find($id);

            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new CategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
    public function topCategoriesLessons()
    {
        try {
            // Fetch top 5 categories with their top 8 lessons
            $categories = MainLesson::withStudentCount()->with(['lesson_contents' => function ($query) {
                $query->orderBy('views', 'desc')->take(8); // Assuming 'views' is a relevant metric
            }])->limit(request('limit', 15))->get();

            return $this->sendResponse(
                new CategoryResource($categories),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
