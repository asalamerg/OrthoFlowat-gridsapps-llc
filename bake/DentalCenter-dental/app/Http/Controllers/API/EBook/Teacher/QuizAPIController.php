<?php

namespace App\Http\Controllers\API\EBook\Teacher;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\API\EBook\CreateQuizAPIRequest;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\QuizResource;
use App\Models\EBook\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class QuizAPIController extends AppBaseController
{
    public function __construct()
    {

        $this->middleware('auth:api-teacher');
    }

    public function index(Request $request)
    {
        try {
            $quizzes = Quiz::Active()->with(['questions' => function ($q) {
                $q->orderby('question_order', 'asc');
            }])->where('teacher_id', auth('api-teacher')->id())
                ->withCount('questions')
                ->orderby('id', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $quizzes_resources = QuizResource::collection($quizzes)->response()->getData(true);


            return $this->sendResponse($this->formatDataAPI('quizzes', $quizzes_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $quiz = Quiz::with(['questions' => function ($q) {
                $q->orderby('question_order', 'asc');
            }])
                ->where('teacher_id', auth('api-teacher')->id())
                ->withCount('questions')->find($id);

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

    public function store(CreateQuizAPIRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);
            $request_data['teacher_id']=auth('api-teacher')->id();
            // Store Data
            $quiz = Quiz::create($request_data);

            $quiz_resources = new QuizResource($quiz);

            // Commit And Redirect on index with Success Message
            DB::commit();

            return $this->sendResponse(
                $quiz_resources,
                __('lang.api.retrieved', ['model' => __('quizzes.singular')])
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

            $quiz = Quiz::find($id);

            if (!$quiz)
                return $this->sendError(trans('backend.api.not_found'));


            // Delete quiz
            $quiz->delete();

            DB::commit();
            return $this->sendSuccess(__('lang.api.deleted'));

        } catch (\Exception $exception) {

            DB::rollBack();
            return $this->sendError($exception->getMessage());

        }
    }
}
