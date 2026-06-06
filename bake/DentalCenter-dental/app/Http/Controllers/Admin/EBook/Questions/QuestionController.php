<?php

namespace App\Http\Controllers\Admin\EBook\Questions;

use App\DataTables\Admin\EBook\QuestionDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Questions\CreateQuestionRequest;
use App\Http\Requests\Admin\EBook\Questions\UpdateQuestionRequest;
use App\Models\EBook\Answer;
use App\Models\EBook\Question;
use App\Models\EBook\Quiz;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class QuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_questions|create_e_books_questions|update_e_books_questions|delete_e_books_questions', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_questions', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_questions', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_questions', ['only' => ['delete']]);
        if (!(\request('quiz_id') && Quiz::find(\request('quiz_id'))))
            abort(404);
    }


    /**
     * List
     * @param QuestionDataTable $questionDataTable
     * @return mixed
     */
    public function index(QuestionDataTable $questionDataTable)
    {
        $quiz_id = \request('quiz_id');
        $quiz = Quiz::find($quiz_id);


        return $questionDataTable->render('admin.e-books.questions.index', ['quiz_id' => request('quiz_id')], compact('quiz'));

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.questions.create');
    }

    /**
     * Store
     * @param CreateQuestionRequest $request
     * @return RedirectResponse
     */
    public function store(CreateQuestionRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'tags']);

            // Store Data
            $question = Question::create($request_data);
            $this->generate_answer_question_helper($question);
            Alert::success(trans('EBook/questions.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/questions.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Question $question */
        $question = Question::find($id);


        if (empty($question)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.questions.index', ['quiz_id' => request('quiz_id')]));
        }
        return view('admin.e-books.questions.edit', compact('question'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateQuestionRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateQuestionRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Question $question */
            $question = Question::find($id);

            if (empty($question)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.questions.index', ['quiz_id' => request('quiz_id')]));
            }

            $request_data = $request->except(['_token','parent_id']);

            $question->fill($request_data);
            $question->save();


            Alert::success(trans('EBook/questions.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/questions.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Question
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $question = Question::find($id);
            // Delete question
            $question->delete();

            DB::commit();
            Alert::success(trans('EBook/questions.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.questions.index', ['quiz_id' => request('quiz_id'),'parent_id'=>request('parent_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/questions.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    public function generate_answer_question_helper($question)
    {
        switch ($question->question_type) {
            case Question::$QUESTION_TYPE_TRUE_FALSE:
                $ans = [[
                    'title' => 'True',
                    'is_correct' => true,
                    'answer_two_gap_match' => 'true',
                    'question_id' => $question->id,
                    'answer_order' => 1,
                    'created_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ], [
                    'title' => 'False',
                    'is_correct' => false,
                    'answer_two_gap_match' => 'false',
                    'question_id' => $question->id,
                    'answer_order' => 2,
                    'created_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]];
                Answer::insert($ans);
                break;
            default:
                return false;
        }


    }

}
