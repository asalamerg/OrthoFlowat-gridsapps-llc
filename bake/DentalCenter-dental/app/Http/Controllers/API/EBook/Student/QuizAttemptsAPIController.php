<?php

namespace App\Http\Controllers\API\EBook\Student;

use App\Http\Controllers\AppBaseController;


use App\Http\Requests\API\EBook\AttemptAnswerAPIRequest;
use App\Http\Requests\API\EBook\AttemptAnswersAPIRequest;
use App\Http\Requests\API\EBook\QuizAttemptAPIRequest;
use App\Models\EBook\Answer;
use App\Models\EBook\Quiz;
use App\Models\EBook\AttemptAnswer;
use App\Models\EBook\PageSection;
use App\Models\EBook\Question;
use App\Models\EBook\QuizAttempt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class QuizAttemptsAPIController extends AppBaseController
{
    public function __construct()
    {
        $this->middleware('auth:api-student');

    }


    public function start_quiz(QuizAttemptAPIRequest $request)
    {
        $quiz_id = $request->input('quiz_id');
        $book_id = $request->input('book_id');
        $quiz = Quiz::find($quiz_id);

        if (!$quiz)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz')]));

        $request_data = $request->except(['book_id', 'quiz_id', 'student_id']);

        $request_data['total_questions'] = Question::where('quiz_id', $quiz_id)->count();
        $request_data['total_marks'] = Question::where('quiz_id', $quiz_id)->sum('question_mark');
        $request_data['total_answered_questions'] = 0;
        $request_data['attempt_status'] = "attempt_started";

        $request_data['attempt_ip'] = request()->ip();
        $request_data['attempt_started_at'] = Carbon::now();

        $request_data['quiz_id'] = $quiz_id;
        $request_data['book_id'] = $book_id;
        $request_data['student_id'] = auth('api-student')->id();
        $quiz_attempt = QuizAttempt::create($request_data);

        return $this->sendResponse($quiz_attempt, trans('backend.api.saved'));

    }

    public function answer_question(AttemptAnswerAPIRequest $request)
    {
        $quiz_attempt_id = $request->input('quiz_attempt_id');
        $question_id = $request->input('question_id');
        $quiz_attempt = QuizAttempt::find($quiz_attempt_id);
        $review_required = false;
        if (!$quiz_attempt)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz_attempt')]));


        $request_data = $request->except(['student_id', 'quiz_id', 'is_correct']);

        $question = Question::find($question_id);
        if(!$question)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.questions')]));


        $question_type = $question->question_type;

        $is_answer_was_correct = false;
        $given_answer = $request->input('given_answer');
        if ($question_type === 'true_false' || $question_type === 'single_choice' || $question_type == Question::$QUESTION_TYPE_SIMILAR_NUMBER_DRAGGING || $question_type == Question::$QUESTION_TYPE_MATCH_ONE_IMAGE) {
            $answer = Answer::find($given_answer);//id for selected ans
            if ($answer)
                $is_answer_was_correct = (bool)$answer->is_correct;
            else
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.answers')]));


        } elseif ($question_type === Question::$QUESTION_TYPE_MULTIPLE_CHOICE||$question_type === Question::$QUESTION_TYPE_MATCHING_MULTIPLE_CHOICE || $question_type == Question::$QUESTION_TYPE_TRUE_DRAGGING || $question_type == Question::$QUESTION_TYPE_IMAGES_BOXES_DRAGGING) {

            $given_answer = array_filter($given_answer, function ($id) {
                return is_numeric($id) && $id > 0;
            });
            $get_original_answers = Answer::where(['question_id' => $question_id, 'question_type' => $question_type, 'is_correct' => 1])
                ->pluck('id')
                ->toArray();


            if (count(array_diff($get_original_answers, $given_answer)) === 0 && count($get_original_answers) === count($given_answer)) {
                $is_answer_was_correct = true;
            }
            $given_answer = json_encode($given_answer);

        } elseif ($question_type === Question::$QUESTION_TYPE_FILL_IN_THE_BLANK || $question_type == Question::$QUESTION_TYPE_COVERED_NUMBER_DRAGGING ) {

            $given_answer = ($given_answer);
            $given_answer = json_encode($given_answer);

            $get_original_answer = Answer::where(['question_id' => $question_id, 'question_type' => $question_type])
                ->first();

            $gap_answer = (array)explode('|', $get_original_answer->answer_two_gap_match);
            $gap_answer = array_map('trim', $gap_answer);

            if (strtolower($given_answer) == strtolower(json_encode($gap_answer))) {
                $is_answer_was_correct = true;
            }

        } elseif ($question_type == Question::$QUESTION_TYPE_SIGN_DRAGGING || $question_type == Question::$QUESTION_TYPE_MATH_CIRCLE_DRAGGING) {
            $given_answer = ($given_answer);
//            $given_answer = json_encode($given_answer);

            $get_original_answer = Answer::where(['question_id' => $question_id, 'question_type' => $question_type])
                ->pluck('answer_two_gap_match')->toArray();

            // $gap_answer = (array)explode('|', $get_original_answer->answer_two_gap_match);
            //$gap_answer = array_map('trim', $gap_answer);

            if (($given_answer) == ($get_original_answer)) {
                $is_answer_was_correct = true;
            }
            Log::info('answer_question',['get_original_answer'=>$get_original_answer,'given_answer'=>$given_answer,'is_equal'=>$given_answer == ($get_original_answer)]);
            $given_answer = json_encode($given_answer);

        } elseif ($question_type === 'open_ended' || $question_type === 'short_answer') {
            $review_required = true;
        } elseif ($question_type === Question::$QUESTION_TYPE_ORDERING || $question_type == Question::$QUESTION_TYPE_DRAG_IMAGES_ORDER || $question_type == Question::$QUESTION_TYPE_COLUMNS_DRAGGING || $question_type === Question::$QUESTION_TYPE_MATCHING || $question_type == Question::$QUESTION_TYPE_PYRAMID_DRAGGING || $question_type == Question::$QUESTION_TYPE_TABLE_DRAGGING_IMAGES || $question_type == Question::$QUESTION_TYPE_TABLE_DRAGGING || $question_type == Question::$QUESTION_TYPE_REELS_DRAGGING || $question_type == Question::$QUESTION_TYPE_MATCHING_WITH_POSITION || $question_type === Question::$QUESTION_TYPE_IMAGE_MATCHING || $question_type == Question::$QUESTION_TYPE_MATH_TABLE_DRAGGING || $question_type == Question::$QUESTION_TYPE_NUMBER_WORDS_DRAGGING) {
            $given_answer = str_replace('"', '', json_encode($given_answer));
            $given_answer = str_replace(' ', '', $given_answer);

            $get_original_answers = Answer::where(['question_id' => $question_id, 'question_type' => $question_type])
                ->orderBy('answer_order', 'ASC')
                ->pluck('id')
                ->toArray();


            if ($given_answer == json_encode($get_original_answers)) {
                $is_answer_was_correct = true;
            }
        } elseif ($question_type ===  Question::$QUESTION_TYPE_IMAGE_ANSWERING || $question_type == Question::$QUESTION_TYPE_NUMBER_DRAGGING) { //TO::DO
            $given_answer = ($given_answer);
            $get_original_answers = Answer::where(['question_id' => $question_id, 'question_type' => $question_type])
                ->orderBy('answer_order', 'ASC')
                ->pluck('title')
                ->toArray();
//            dd($get_original_answers,$given_answer);
            // Convert arrays to JSON strings
            $given_answer_json = json_encode($given_answer);
            $get_original_answers_json = json_encode($get_original_answers);

            // Check if JSON strings are equal
            if ($given_answer_json == $get_original_answers_json) {
                $is_answer_was_correct = true;
            }
//            return response()->json(['$given_answer== $get_original_answers'=>$given_answer==$get_original_answers,'$given_answer_json === $get_original_answers_json'=>$given_answer_json === $get_original_answers_json,'get_original_answers'=>$get_original_answers,"given_answer"=>$given_answer]);

            $given_answer = json_encode($given_answer);

        } elseif ($question_type === Question::$QUESTION_TYPE_IMAGE_MATCHING_IMAGE) { //TO::DO
            $given_answer = ($given_answer);
//            $given_answer = json_encode($given_answer);
            $get_original_answers = Answer::where(['question_id' => $question_id, 'question_type' => $question_type])
//                ->orderBy('answer_order', 'ASC')
                ->pluck('answer_img')
                ->toArray();



            foreach ($get_original_answers as $index => $original_answer) {
                $get_original_answers[$index] = asset(Answer::$uploadPath . $original_answer);

            }

            // Convert arrays to JSON strings
            $given_answer_json = json_encode($given_answer);
            $get_original_answers_json = json_encode($get_original_answers);

            // Check if JSON strings are equal
            if ($given_answer_json === $get_original_answers_json) {
                $is_answer_was_correct = true;
            }

//            if (Arr::isAssoc($given_answer) === Arr::isAssoc($get_original_answers) && Arr::isAssoc($given_answer) && Arr::sortRecursive($given_answer) === Arr::sortRecursive($get_original_answers)) {
//                $is_answer_was_correct = true;
//            }
            $given_answer = json_encode($given_answer);
        }
        $question_mark = $is_answer_was_correct ? $question->question_mark : 0;
        if(request('teacher_review')){
            $request_data['achieved_mark'] = 0;
            $request_data['is_correct'] =null;
            $review_required = true;
        }
        else {
            $request_data['achieved_mark'] = $question_mark;

            $request_data['is_correct'] = $is_answer_was_correct ? 1 : 0;
        }
        $request_data['given_answer'] = $given_answer;
        $request_data['question_mark'] = $question->question_mark;
        $request_data['minus_mark'] = 0;
        $request_data['quiz_id'] = $quiz_attempt->quiz_id;
        $request_data['student_id'] = auth('api-student')->id();

        /* check if question_type open ended or short ans the set is_correct default value null before saving*/

        if (in_array($question_type, array('open_ended', 'short_answer'))) {
            $request_data['is_correct'] = null;
        }
        $attempt_answer = AttemptAnswer::create($request_data);


        //start update quiz_attempt
        $questions_answered_correct = AttemptAnswer::where(['quiz_attempt_id' => $quiz_attempt_id, 'is_correct' => 1, 'student_id' => auth('api-student')->id()])->pluck('question_id')->toArray();
        $total_earned_marks = Question::whereIn('id', $questions_answered_correct)->sum('question_mark');
        $attempt_info = [
            'total_answered_questions' => AttemptAnswer::where('quiz_attempt_id', $quiz_attempt_id)->count(),
            'earned_marks' =>$total_earned_marks  ? :0,

        ];

        if ($review_required) {
            $attempt_info['attempt_status'] = 'review_required';
        }
        if ($attempt_info['total_answered_questions'] == $quiz_attempt->total_questions) {
            $attempt_info['attempt_status'] = 'attempt_ended';
            $attempt_info['attempt_ended_at'] = Carbon::now();
        }


        $quiz_attempt->update($attempt_info);
        //end update quiz_attempt

        return $this->sendResponse($attempt_answer, trans('backend.api.saved'));

    }
    public function answer_questions(AttemptAnswersAPIRequest $request)
    {
        $quiz_attempt_id = $request->input('quiz_attempt_id');
        $quiz_attempt = QuizAttempt::find($quiz_attempt_id);

        if (!$quiz_attempt) {
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz_attempt')]));
        }

        $answers = $request->input('answers');
        $total_earned_marks = 0;
        $review_required = false;
        $response_data = [];

        foreach ($answers as $answer_data) {
            $question_id = $answer_data['question_id'];
            $question = Question::find($question_id);

            if (!$question) {
                $response_data[] = [
                    'question_id' => $question_id,
                    'status' => 'error',
                    'message' => trans('backend.api.not_found_model', ['model' => trans('backend.questions')])
                ];
                continue;
            }

            $question_type = $question->question_type;
            $given_answer = $answer_data['given_answer'];
            $is_answer_was_correct = false;

            // Check answer based on question type
            if ($question_type === 'true_false' || $question_type === 'single_choice' || $question_type == Question::$QUESTION_TYPE_SIMILAR_NUMBER_DRAGGING || $question_type == Question::$QUESTION_TYPE_MATCH_ONE_IMAGE) {
                $answer = Answer::find($given_answer);
                if ($answer) {
                    $is_answer_was_correct = (bool)$answer->is_correct;
                } else {
                    $response_data[] = [
                        'question_id' => $question_id,
                        'status' => 'error',
                        'message' => trans('backend.api.not_found_model', ['model' => trans('backend.answers')])
                    ];
                    continue;
                }
            } elseif ($question_type === Question::$QUESTION_TYPE_MULTIPLE_CHOICE || $question_type === Question::$QUESTION_TYPE_MATCHING_MULTIPLE_CHOICE || $question_type == Question::$QUESTION_TYPE_TRUE_DRAGGING || $question_type == Question::$QUESTION_TYPE_IMAGES_BOXES_DRAGGING) {
                $given_answer = array_filter($given_answer, function ($id) {
                    return is_numeric($id) && $id > 0;
                });
                $correct_answers = Answer::where(['question_id' => $question_id, 'question_type' => $question_type, 'is_correct' => 1])
                    ->pluck('id')
                    ->toArray();

                if (count(array_diff($correct_answers, $given_answer)) === 0 && count($correct_answers) === count($given_answer)) {
                    $is_answer_was_correct = true;
                }
                $given_answer = json_encode($given_answer);
            }
            // Continue with other question types here...
            // For simplicity, we omit them, but you can add other conditions as needed.

            $question_mark = $is_answer_was_correct ? $question->question_mark : 0;

            // Store each answer in the database
            $request_data = [
                'quiz_attempt_id' => $quiz_attempt_id,
                'student_id' => auth('api-student')->id(),
                'question_id' => $question_id,
                'given_answer' => json_encode($given_answer),
                'achieved_mark' => $question_mark,
                'is_correct' => $is_answer_was_correct ? 1 : 0,
                'question_mark' => $question->question_mark,
                'minus_mark' => 0,
                'quiz_id' => $quiz_attempt->quiz_id,
            ];

            if (in_array($question_type, ['open_ended', 'short_answer'])) {
                $request_data['is_correct'] = null;
                $review_required = true;
            }

            AttemptAnswer::create($request_data);
            $total_earned_marks += $question_mark;

            $response_data[] = [
                'question_id' => $question_id,
                'status' => 'success',
                'is_correct' => $is_answer_was_correct,
                'achieved_mark' => $question_mark
            ];
        }

        // Update quiz attempt
        $attempt_info = [
            'total_answered_questions' => AttemptAnswer::where('quiz_attempt_id', $quiz_attempt_id)->count(),
            'earned_marks' => $total_earned_marks ?: 0,
        ];

        if ($review_required) {
            $attempt_info['attempt_status'] = 'review_required';
        }
        if ($attempt_info['total_answered_questions'] == $quiz_attempt->total_questions) {
            $attempt_info['attempt_status'] = 'attempt_ended';
            $attempt_info['attempt_ended_at'] = Carbon::now();
        }

        $quiz_attempt->update($attempt_info);

        $final_data=[
            'response_data'=>$response_data,
            'quiz_attempt'=>$quiz_attempt,
        ];

        return $this->sendResponse($final_data, trans('backend.api.saved'));
    }

    public function quizzes(Request $request)
    {
        $student_id = auth('api-student')->id();
        $quizzes_attempts = QuizAttempt::with(['quiz', 'book', 'student', 'page_section'])
            ->whereHas('book')
            ->where('student_id', $student_id)
            ->when(request('selected_book_id'), function ($q) {
                $q->where('book_id', request('selected_book_id'));
            })
            ->when(request('selected_from') && request('selected_to'), function ($q) {
                $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
            })
            ->select('*', \DB::raw('count(*) as total_attempt'))
            ->groupBy('page_section_id')
            ->orderby('id', 'asc')
            ->paginate(env('BACKEND_PAGINATION'));

        $charts = $this->quizzes_chart($student_id);
        $data['quizzes_attempts'] = $quizzes_attempts;
        $data['charts'] = $charts;

        return $this->sendResponse($data, trans('backend.api.saved'));
    }
    public function attemptAnswerByQuestion(Request $request)
    {
        $student_id = auth('api-student')->id();
        $attempt_answer = AttemptAnswer::where('student_id', $student_id)
            ->where('question_id',$request->question_id)
            ->first();

        if(!$attempt_answer)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.attempt_answer')]));


        return $this->sendResponse($attempt_answer, trans('backend.api.saved'));
    }

    public function quiz_attempts($quiz_id, Request $request)
    {


        $quiz = Quiz::find($quiz_id);
        $student_id = auth('api-student')->id();

        if (!$quiz)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz_attempts')]));

        $quiz_attempts = QuizAttempt::with(['quiz', 'book', 'student', 'page_section'])
            ->whereHas('book')
            ->where('student_id', $student_id)
            ->where('quiz_id', $quiz_id)
            ->when(request('selected_book_id'), function ($q) {
                $q->where('book_id', request('selected_book_id'));
            })
            ->when(request('selected_from') && request('selected_to'), function ($q) {
                $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
            })
            ->orderby('id', 'asc')
            ->paginate(env('BACKEND_PAGINATION'));

        $charts = $this->quiz_attempts_chart($student_id, $quiz_id);
        $data['quiz_attempts'] = $quiz_attempts;
        $data['charts'] = $charts;

        return $this->sendResponse($data, trans('backend.api.saved'));
    }

    public function attempt_answers($quiz_attempt_id)
    {


        $quiz_attempt = QuizAttempt::with(['quiz', 'book'])
            ->where(['student_id' => auth('api-student')->id()])
            ->find($quiz_attempt_id);
        if (!$quiz_attempt)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.quiz_attempt')]));


        $attempt_answers = AttemptAnswer::with(['question'])
            ->where('quiz_attempt_id', $quiz_attempt_id)
            ->orderby('id', 'asc')
            ->paginate(env('BACKEND_PAGINATION'));


        $charts = $this->attempt_answers_chart($quiz_attempt_id);

        $data['quiz_attempt'] = $quiz_attempt;
        $data['attempt_answers'] = $attempt_answers;
        $data['charts'] = $charts;

        return $this->sendResponse($data, trans('backend.api.received'));

    }

    public function quizzes_chart($student_id)
    {
        $data = [];
        $charts = [
            ['chart_key' => 'book_id', 'chart_name' => __('backend.book'), 'foreign' => true, 'relation' => 'book', 'title' => 'title_en'],
            ['chart_key' => 'page_section_id', 'chart_name' => __('backend.page_section'), 'foreign' => true, 'relation' => 'page_section', 'title' => 'title'],
        ];
        foreach ($charts as $chart) {
            if ($chart['foreign'])
                $cf_details_lines = QuizAttempt::with(['book', 'page_section'])->whereHas('book')->select('id', 'book_id', 'student_id', 'page_section_id', \DB::raw('CAST(count(*) AS UNSIGNED) as num'))
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();
            else
                $cf_details_lines = QuizAttempt::select(\DB::raw('CAST(count(*) AS UNSIGNED) as num'), "{$chart["chart_key"]} as label")
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();

            $data[$chart['chart_key']] = $cf_details_lines;

        }
        return $data;

    }

    public function quiz_attempts_chart($student_id, $quiz_id)
    {
        $data = [];
        $charts = [
            ['chart_key' => 'attempt_started_at', 'chart_name' => __('backend.attempt_started_at'), 'foreign' => false],
            ['chart_key' => 'attempt_ended_at', 'chart_name' => __('backend.attempt_ended_at'), 'foreign' => false],
            ['chart_key' => 'attempt_status', 'chart_name' => __('backend.attempt_status'), 'foreign' => false],
            ['chart_key' => 'book_id', 'chart_name' => __('backend.book'), 'foreign' => true, 'relation' => 'book', 'title' => 'title_en'],
            ['chart_key' => 'page_section_id', 'chart_name' => __('backend.page_section'), 'foreign' => true, 'relation' => 'page_section', 'title' => 'title'],
        ];
        foreach ($charts as $chart) {
            if ($chart['foreign'])
                $cf_details_lines = QuizAttempt::with(['book', 'page_section', 'quiz'])->select('id', 'quiz_id', 'book_id', 'student_id', 'page_section_id', \DB::raw('CAST(count(*) AS UNSIGNED) as num'))
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->where('quiz_id', $quiz_id)
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();
            else
                $cf_details_lines = QuizAttempt::select(\DB::raw('CAST(count(*) AS UNSIGNED) as num'), "{$chart["chart_key"]} as label")
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->where('quiz_id', $quiz_id)
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();

            $data[$chart['chart_key']] = $cf_details_lines;

        }
        return $data;

    }

    public function attempt_answers_chart($quiz_attempt_id)
    {
        $data = [];
        $charts = [
            ['chart_key' => 'is_correct', 'chart_name' => __('backend.is_correct'), 'foreign' => false],
        ];
        foreach ($charts as $chart) {
            if ($chart['foreign'])
                $cf_details_lines = AttemptAnswer::with(['question'])->select('id', 'quiz_id', 'question_id', 'student_id', \DB::raw('CAST(count(*) AS UNSIGNED) as num'))
                    ->where('quiz_attempt_id', $quiz_attempt_id)
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();
            else
                $cf_details_lines = AttemptAnswer::select(\DB::raw('CAST(count(*) AS UNSIGNED) as num'), "{$chart["chart_key"]} as label")
                    ->where('quiz_attempt_id', $quiz_attempt_id)
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();


            $data[$chart['chart_key']] = $cf_details_lines;

        }
        return $data;

    }


}
