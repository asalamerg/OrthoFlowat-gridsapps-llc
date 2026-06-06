<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\QuizResource;
use App\Models\EBook\Quiz;
use Illuminate\Http\Request;


class QuizAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $quizzes = Quiz::Active()
                ->when($request->question_category_id, function ($q) use ($request) {
                    return $q->where('question_category_id', $request->question_category_id);
                })
                ->with([
                    'questions' => function ($q) {
                        $q->orderby('question_order', 'asc');
                    },
                    'skills'
                ])
                ->withCount('questions')
                ->orderby('id', 'asc')->paginate(env('BACKEND_PAGINATION'));
            $quizzes_resources = QuizResource::collection($quizzes)->response()->getData(true);


            return $this->sendResponse($this->formatDataAPI('quizzes', $quizzes_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $quiz = Quiz::with([
                'questions' => function ($q) {
                    $q->orderby('question_order', 'asc');
                },
                'skills'
            ])->withCount('questions')->find($id);

            if (!$quiz)
                return $this->sendError(trans('backend.api.not_found'));

            $quiz_resources = new QuizResource($quiz);
            return $this->sendResponse(
                $quiz_resources,
                __('lang.api.retrieved', ['model' => __('quizzes.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
