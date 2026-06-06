<?php

namespace App\Http\Controllers\API\EBook\Teacher;

use App\Models\EBook\Quiz;
use App\Models\EBook\Answer;
use Illuminate\Http\Request;
use App\Models\EBook\Question;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\EBook\QuizResource;
use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\QuestionResource;
use App\Http\Requests\API\EBook\CreateQuizAPIRequest;
use App\Http\Requests\API\EBook\CreateQuestionAPIRequest;
use App\Http\Requests\API\EBook\UpdateQuestionAPIRequest;


class QuestionAPIController extends AppBaseController
{
    public function __construct()
    {

        $this->middleware('auth:api-teacher');
    }


    public function store(CreateQuestionAPIRequest $request)
    {
        try {
            DB::beginTransaction();

            // Store Data
            $request_data = $request->except(['_token', 'tags', 'answers']);

            // Store Data
            $question = Question::create($request_data);

            if ($request->has('answers')) {
                foreach ($request->answers as $answer) {
                    $data = collect($answer)->toArray();
                    $data['question_id'] = $question->id;
                    $this->answer_store($data);
                }
            }

            $question_resources = new QuestionResource($question);

            // Commit And Redirect on index with Success Message
            DB::commit();

            return $this->sendResponse(
                $question_resources,
                __('lang.api.retrieved', ['model' => __('questions.singular')])
            );
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function update($id, UpdateQuestionAPIRequest $request)
    {
        try {
            DB::beginTransaction();


            // Store Data
            $request_data = $request->except(['_token', 'tags', 'answers']);

            /** @var Question $question */
            $question = Question::find($id);

            if (empty($question)) {
                return $this->sendError(trans('backend.api.not_found'));
            }

            $question->fill($request_data);
            $question->save();

            if ($request->has('answers')) {
                foreach ($request->answers as $answer) {
                    $data = collect($answer)->toArray();
                    $data['question_id'] = $question->id;
                    $this->answer_store($data);
                }
            }

            $question_resources = new QuestionResource($question);

            // Commit And Redirect on index with Success Message
            DB::commit();

            return $this->sendResponse(
                $question_resources,
                __('lang.api.retrieved', ['model' => __('questions.singular')])
            );
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }


    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $question = Question::find($id);

            if (!$question)
                return $this->sendError(trans('lang.api.not_found'));


            // Delete quiz
            $question->delete();

            DB::commit();
            return $this->sendSuccess(__('lang.api.deleted'));
        } catch (\Exception $exception) {

            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function answer_store($data)
    {
        $request_data = $data;
        $question = Question::with('answers')->find($data['question_id']);
        $request_data['question_type'] = $question->question_type;

        //update other answer
        if (($question->question_type == Question::$QUESTION_TYPE_SINGLE_CHOICE && collect($data)->has('is_correct')) || ($question->question_type == Question::$QUESTION_TYPE_ODD_WORD && collect($data)->has('is_correct'))) {
            if ($question->answers && !empty($request->is_correct))
                $question->answers()->update([
                    'is_correct' => false,
                ]);
        } elseif ($question->question_type == Question::$QUESTION_TYPE_MULTIPLE_CHOICE || $question->question_type == Question::$QUESTION_TYPE_TRUE_FALSE) {
            if (!collect($data)->has('is_correct'))
                $request_data['is_correct'] = false;
        } elseif ($question->question_type == Question::$QUESTION_TYPE_ORDERING) {
            $request_data['answer_order'] = $question->answers()->count() + 1;
        }

        // Store Data
        $answer = Answer::updateOrCreate(
            [
                'id' => isset($request_data['id']) ? $request_data['id'] : null,
            ],
            $request_data
        );
    }
}
