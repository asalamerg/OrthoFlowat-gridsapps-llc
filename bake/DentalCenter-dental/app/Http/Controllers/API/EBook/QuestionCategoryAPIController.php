<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Models\EBook\QuestionCategory;
use Illuminate\Http\Request;

class QuestionCategoryAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $categories = QuestionCategory::paginate(env('BACKEND_PAGINATION', 10));

            $categories_resources = \App\Http\Resources\EBook\QuestionCategoryResource::collection($categories)->response()->getData(true);

            return $this->sendResponse($this->formatDataAPI('question_categories', $categories_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
