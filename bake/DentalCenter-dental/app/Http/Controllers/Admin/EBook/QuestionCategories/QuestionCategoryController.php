<?php

namespace App\Http\Controllers\Admin\EBook\QuestionCategories;

use App\DataTables\Admin\EBook\QuestionCategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\QuestionCategories\CreateQuestionCategoryRequest;
use App\Http\Requests\Admin\EBook\QuestionCategories\UpdateQuestionCategoryRequest;
use App\Models\EBook\QuestionCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class QuestionCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_question_categories|create_e_books_question_categories|update_e_books_question_categories|delete_e_books_question_categories', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_question_categories', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_question_categories', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_question_categories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param QuestionCategoryDataTable $question_categoryDataTable
     * @return mixed
     */
    public function index(QuestionCategoryDataTable $question_categoryDataTable)
    {

        return $question_categoryDataTable->render('admin.e-books.question_categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.question_categories.create');
    }

    /**
     * Store
     * @param CreateQuestionCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateQuestionCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token']);
        


            // Store Data
            $question_category = QuestionCategory::create($request_data);

          

            Alert::success(trans('EBook/question_categories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
           // dd($request->all(),$exception->getTrace());
            Alert::error(trans('EBook/question_categories.plural'), $exception->getMessage());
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
        /** @var QuestionCategory $question_category */
        $question_category = QuestionCategory::find($id);


        if (empty($question_category)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.question_categories.index'));
        }
        return view('admin.e-books.question_categories.edit', compact('question_category'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateQuestionCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateQuestionCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var QuestionCategory $question_category */
            $question_category = QuestionCategory::find($id);

            if (empty($question_category)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.question_categories.index'));
            }

            $request_data = $request->except(['_token']);
          

            $question_category->fill($request_data);
            $question_category->save();

            Alert::success(trans('EBook/question_categories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/question_categories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete QuestionCategory
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $question_category = QuestionCategory::find($id);
            // Delete question_category
            $question_category->delete();

            DB::commit();
            Alert::success(trans('EBook/question_categories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.question_categories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/question_categories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
