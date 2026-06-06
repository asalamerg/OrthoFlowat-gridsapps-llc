<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\QuestionResource;
use App\Http\Resources\EBook\UnitResource;
use App\Models\EBook\Book;
use App\Models\EBook\Lesson;
use App\Models\EBook\Question;
use App\Models\EBook\Quiz;
use App\Models\EBook\Unit;
use Illuminate\Http\Request;


class QuestionAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $quiz_id = $request->input('quiz_id');

            if (!Quiz::find($quiz_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz')]));

            $questions = Question::with(['quiz', 'answers' => function ($q) {
                $q->orderby('answer_order', 'asc');
            }])->withCount('answers')
                ->where('quiz_id', $quiz_id)
                ->orderby('question_order', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $questions_resources = QuestionResource::collection($questions)->response()->getData(true);


            return $this->sendResponse($this->formatDataAPI('questions', $questions_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $question = Question::with(['quiz', 'children.answers' => function ($q) {
                $q->orderby('answer_order', 'asc');
            }, 'answers' => function ($q) {
                $q->orderby('answer_order', 'asc');
            }])->withCount('answers')
                ->find($id);
            if (!$question)
                return $this->sendError(trans('backend.api.not_found'));

            $question_resources = new QuestionResource($question);
            return $this->sendResponse(
                $question_resources,
                __('lang.api.retrieved', ['model' => __('questions.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
