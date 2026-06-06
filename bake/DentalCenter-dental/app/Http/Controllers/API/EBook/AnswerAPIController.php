<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\AnswerResource;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\UnitResource;
use App\Models\EBook\Answer;
use App\Models\EBook\Book;
use App\Models\EBook\Lesson;
use App\Models\EBook\Question;
use App\Models\EBook\Unit;
use Illuminate\Http\Request;


class AnswerAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $question_id = $request->input('question_id');

            if (!Question::find($question_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.question')]));

            $answers = Answer::where('question_id', $question_id)
                ->orderby('answer_order', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $answers_resources = AnswerResource::collection($answers)->response()->getData(true);



            return $this->sendResponse($this->formatDataAPI('answers', $answers_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $answer = Answer::find($id);

            if (! $answer)
                return $this->sendError(trans('backend.api.not_found'));

            $answer_resources = new AnswerResource($answer);
            return $this->sendResponse(
                $answer_resources,
                __('lang.api.retrieved', ['model' => __('answers.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
