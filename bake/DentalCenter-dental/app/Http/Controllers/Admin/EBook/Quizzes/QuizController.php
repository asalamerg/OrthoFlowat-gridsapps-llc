<?php

namespace App\Http\Controllers\Admin\EBook\Quizzes;

use App\DataTables\Admin\EBook\QuizDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Quizzes\CreateQuizRequest;
use App\Http\Requests\Admin\EBook\Quizzes\UpdateQuizRequest;
use App\Models\EBook\Quiz;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class QuizController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_quizzes|create_e_books_quizzes|update_e_books_quizzes|delete_e_books_quizzes', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_quizzes', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_quizzes', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_quizzes', ['only' => ['delete']]);
    }


    /**
     * List
     * @param QuizDataTable $quizDataTable
     * @return mixed
     */
    public function index(QuizDataTable $quizDataTable)
    {

        return $quizDataTable->render('admin.e-books.quizzes.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.quizzes.create');
    }

    /**
     * Store
     * @param CreateQuizRequest $request
     * @return RedirectResponse
     */
    public function store(CreateQuizRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'tags', 'skills']);

            // Store Data
            $quiz = Quiz::create($request_data);

            if ($request->has('skills')) {
                $quiz->skills()->sync($request->skills);
            }

            Alert::success(trans('EBook/quizzes.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/quizzes.plural'), $exception->getMessage());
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
        /** @var Quiz $quiz */
        $quiz = Quiz::find($id);


        if (empty($quiz)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.quizzes.index'));
        }
        return view('admin.e-books.quizzes.edit', compact('quiz'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateQuizRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateQuizRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Quiz $quiz */
            $quiz = Quiz::find($id);

            if (empty($quiz)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.quizzes.index'));
            }

            $request_data = $request->except(['_token', 'skills']);

            $quiz->fill($request_data);
            $quiz->save();

            if ($request->has('skills')) {
                $quiz->skills()->sync($request->skills);
            } else {
                $quiz->skills()->detach();
            }


            Alert::success(trans('EBook/quizzes.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/quizzes.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Quiz
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $quiz = Quiz::find($id);
            // Delete quiz
            $quiz->delete();

            DB::commit();
            Alert::success(trans('EBook/quizzes.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.quizzes.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/quizzes.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
