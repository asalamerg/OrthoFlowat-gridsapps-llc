<?php

namespace App\Http\Controllers\Admin\Categories;

use App\DataTables\Admin\CategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Categories\CreateCategoryRequest;
use App\Http\Requests\Admin\Categories\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\CategoryTranslation;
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
         $this->middleware('permission:read_categories|create_categories|update_categories|delete_categories', ['only' => ['index']]);
         $this->middleware('permission:create_categories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_categories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_categories', ['only' => ['destroy']]);
    }


    /**
     * List Investor
     * @param CategoryDataTable $categoryDataTable
     * @return mixed
     */
    public function index(CategoryDataTable $categoryDataTable)
    {

        return $categoryDataTable->render('admin.categories.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.categories.create');
    }




    public function store(CreateCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');

            // Store Data
            $category = Category::create($request_data);
            //$categoryTranslation = CategoryTranslation::create($request_data); echo '4';
            Alert::success(trans('categories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('categories.plural'), $exception->getMessage());

            return redirect()->back();
        }


    }

    /**
     * Edit Investor
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Category $category */
        $category = Category::find($id);


        if (empty($category)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('categories.index'));
        }
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Category $Category */
            $category = Category::find($id);

            if (empty($category)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('categories.index'));
            }

            $request_data = $request->except('_token');

            $category->fill($request_data);
            $category->save();

            Alert::success(trans('categories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect(route('categories.index'));
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('categories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Category
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $category = Category::find($id);
            // Delete category
            $category->delete();

            DB::commit();
            Alert::success(trans('categories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('categories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('categories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
