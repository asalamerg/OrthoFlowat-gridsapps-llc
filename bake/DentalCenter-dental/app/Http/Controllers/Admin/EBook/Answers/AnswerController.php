<?php

namespace App\Http\Controllers\Admin\EBook\Answers;

use App\DataTables\Admin\EBook\AnswerDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Answers\CreateAnswerRequest;
use App\Http\Requests\Admin\EBook\Answers\UpdateAnswerRequest;
use App\Models\EBook\Answer;
use App\Models\EBook\Question;
use App\Models\EBook\Quiz;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class AnswerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_answers|create_e_books_answers|update_e_books_answers|delete_e_books_answers', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_answers', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_answers', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_answers', ['only' => ['delete']]);
        if (!(\request('question_id') && Question::find(\request('question_id'))))
            abort(404);
    }


    /**
     * List
     * @param AnswerDataTable $answerDataTable
     * @return mixed
     */
    public function index(AnswerDataTable $answerDataTable)
    {
        $question_id = \request('question_id');

        $question = Question::find($question_id);



        return $answerDataTable->with(['question_id'=>$question_id])->render('admin.e-books.answers.index',compact('question_id','question'));

    }

    /**
     * Create
     *
     */
    public function create()
    {
        $question_id = \request('question_id');
        $question = Question::find($question_id);

        return view('admin.e-books.answers.create',compact('question'));
    }

    /**
     * Store
     * @param CreateAnswerRequest $request
     * @return RedirectResponse
     */
    public function store(CreateAnswerRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);
            $question = Question::with('answers')->find($request->question_id);
            $request_data['question_type'] = $question->question_type;

            //update other answer
            if (($question->question_type == Question::$QUESTION_TYPE_SINGLE_CHOICE && $request->has('is_correct'))|| ($question->question_type == Question::$QUESTION_TYPE_ODD_WORD && $request->has('is_correct'))) {
                if ($question->answers && !empty($request->is_correct))
                    $question->answers()->update([
                        'is_correct' => false,
                    ]);
            } elseif ($question->question_type == Question::$QUESTION_TYPE_MULTIPLE_CHOICE || $question->question_type == Question::$QUESTION_TYPE_TRUE_FALSE) {
                if (!$request->has('is_correct'))
                    $request_data['is_correct'] = false;
            } elseif ($question->question_type == Question::$QUESTION_TYPE_ORDERING) {
                $request_data['answer_order'] = $question->answers()->count() + 1;

            }

            // Store Data
            $answer = Answer::create($request_data);

            Alert::success(trans('EBook/answers.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/answers.plural'), $exception->getMessage());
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
        /** @var Answer $answer */
        $answer = Answer::find($id);


        if (empty($answer)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.answers.index', ['question_id' => request('question_id')]));
        }
        $question_id = \request('question_id');
        $question = Question::find($question_id);
        return view('admin.e-books.answers.edit', compact('answer','question'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateAnswerRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateAnswerRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Answer $answer */
            $answer = Answer::find($id);

            if (empty($answer)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.answers.index', ['question_id' => request('question_id')]));
            }
            $question = Question::with('answers')->find($answer->question_id);

            $request_data = $request->except('_token');
            //update other answer
            if ($question->question_type == Question::$QUESTION_TYPE_SINGLE_CHOICE && $request->has('is_correct')) {
                if ($question->answers)
                    $question->answers()->update([
                        'is_correct' => false,
                    ]);
            } elseif ($question->question_type == Question::$QUESTION_TYPE_MULTIPLE_CHOICE || $question->question_type == Question::$QUESTION_TYPE_TRUE_FALSE) {
                if (!$request->has('is_correct'))
                    $request_data['is_correct'] = false;
                if( $question->question_type == Question::$QUESTION_TYPE_TRUE_FALSE)
                    $question->answers()->update([
                        'is_correct' => false,
                    ]);
            }

            $answer->fill($request_data);
            $answer->save();


            Alert::success(trans('EBook/answers.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/answers.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Answer
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $answer = Answer::find($id);
            // Delete answer
            $answer->delete();

            DB::commit();
            Alert::success(trans('EBook/answers.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.answers.index', ['question_id' => request('question_id'),'parent_id'=>request('parent_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/answers.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
