<?php

namespace App\Http\Controllers\Admin\Articles;

use App\DataTables\Admin\ArticleCategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Articles\Categories\CreateArticleCategoryRequest;
use App\Http\Requests\Admin\Articles\Categories\UpdateArticleCategoryRequest;
use App\Models\ArticleCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_articleCategories|create_articleCategories|update_articleCategories|delete_articleCategories', ['only' => ['index']]);
         $this->middleware('permission:create_articleCategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_articleCategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_articleCategories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ArticleCategoryDataTable $articlesCategoryDataTable
     * @return mixed
     */
    public function index(ArticleCategoryDataTable $articlesCategoryDataTable)
    {

        return $articlesCategoryDataTable->render('admin.articles.categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.articles.categories.create');
    }

    /**
     * Store
     * @param CreateArticleCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateArticleCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $articleCategory = ArticleCategory::create($request_data);
            Alert::success(trans('articleCategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('articleCategories.plural'), $exception->getMessage());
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
        /** @var ArticleCategory $ArticleCategory */
        $articleCategory = ArticleCategory::find($id);


        if (empty($articleCategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('articleCategories.index'));
        }
        return view('admin.articles.categories.edit', compact('articleCategory'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateArticleCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateArticleCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ArticleCategory $ArticleCategory */
            $articleCategory = ArticleCategory::find($id);

            if (empty($articleCategory)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('articleCategories.index'));
            }

            $request_data = $request->except('_token');

            $articleCategory->fill($request_data);
            $articleCategory->save();

            Alert::success(trans('articleCategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('articleCategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete articleCategory
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $articleCategory = ArticleCategory::find($id);
            // Delete articleCategory
            $articleCategory->delete();

            DB::commit();
            Alert::success(trans('articleCategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('articleCategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('articleCategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
