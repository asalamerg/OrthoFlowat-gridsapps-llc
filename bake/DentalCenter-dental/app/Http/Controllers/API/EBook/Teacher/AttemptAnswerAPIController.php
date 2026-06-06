<?php

namespace App\Http\Controllers\API\EBook\Teacher;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\API\EBook\CreateAssignmentAPIRequest;
use App\Http\Requests\API\EBook\CreateQuizAPIRequest;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\QuizResource;
use App\Models\EBook\Assignment;
use App\Models\EBook\AttemptAnswer;
use App\Models\EBook\Question;
use App\Models\EBook\Quiz;
use App\Models\EBook\QuizAttempt;
use App\Models\EBook\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AttemptAnswerAPIController extends AppBaseController
{
    public function __construct()
    {

        $this->middleware('auth:api-teacher');
    }

    public function index(Request $request)
    {
        try {
            $teacher = Teacher::find(auth('api-teacher')->id());
            $schools = $teacher->schools->pluck('id')->toArray();
            $school_classes = $teacher->school_classes->pluck('id')->toArray();
            $AttemptAnswers = AttemptAnswer::with(['student', 'question', 'quiz' => function ($q) use ($schools, $school_classes) {
                $q->where('teacher_id', auth('api-teacher')->id())
                    ->orWhere(function ($q) use ($schools, $school_classes) {
                        $q->whereIn('school_id', $schools)
                            ->whereIn('school_class_id', $school_classes);
                    });
            }])->whereHas('quiz', function ($q) use ($schools, $school_classes) {
                $q->where('teacher_id', auth('api-teacher')->id())
                    ->orWhere(function ($q) use ($schools, $school_classes) {
                        $q->whereIn('school_id', $schools)
                            ->whereIn('school_class_id', $school_classes);
                    });

            })
                ->whereNull('is_correct')
                ->orderby('id', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));


            return $this->sendResponse($AttemptAnswers, trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }


    public function update($id, Request $request)
    {
        try {


            DB::beginTransaction();
            $AttemptAnswer = AttemptAnswer::find($id);
            if (!$AttemptAnswer)
                return $this->sendError(trans('backend.api.not_found'));


            $request_data = $request->only(['achieved_mark', 'is_correct']);
            $AttemptAnswer->fill($request_data);
            $AttemptAnswer->save();

            $quiz_attempt = QuizAttempt::find($AttemptAnswer->quiz_attempt_id);

            //start update quiz_attempt
            $questions_answered_correct = AttemptAnswer::where(['quiz_attempt_id' => $AttemptAnswer->quiz_attempt_id, 'is_correct' => 1, 'student_id' => $AttemptAnswer->student_id])->pluck('question_id')->toArray();
            $total_earned_marks = Question::whereIn('id', $questions_answered_correct)->sum('question_mark');
            $attempt_info = [
                'total_answered_questions' => AttemptAnswer::where('quiz_attempt_id', $AttemptAnswer->quiz_attempt_id)->count(),
                'earned_marks' => $total_earned_marks ?: 0,

            ];

            $quiz_attempt->update($attempt_info);
            //end update quiz_attempt

            // Commit And Redirect on index with Success Message
            DB::commit();

            return $this->sendResponse(
                $AttemptAnswer->refresh(),
                __('lang.api.retrieved', ['model' => __('attempt_answers.singular')])
            );
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }


    }


}
