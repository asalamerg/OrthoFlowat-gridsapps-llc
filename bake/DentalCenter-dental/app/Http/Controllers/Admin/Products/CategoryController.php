<?php

namespace App\Http\Controllers\Admin\Products;

use App\DataTables\Admin\ProductCategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Products\Categories\CreateProductCategoryRequest;
use App\Http\Requests\Admin\Products\Categories\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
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
         $this->middleware('permission:read_productCategories|create_productCategories|update_productCategories|delete_productCategories', ['only' => ['index']]);
         $this->middleware('permission:create_productCategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_productCategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_productCategories', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ProductCategoryDataTable $productCategoryDataTable
     * @return mixed
     */
    public function index(ProductCategoryDataTable $productCategoryDataTable)
    {

        return $productCategoryDataTable->render('admin.products.categories.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.products.categories.create');
    }

    /**
     * Store
     * @param CreateproductCategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateProductCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $productCategory = ProductCategory::create($request_data);
            Alert::success(trans('productCategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('productCategories.plural'), $exception->getMessage());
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
        /** @var productCategory $productCategory */
        $productCategory = ProductCategory::find($id);


        if (empty($productCategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('productCategories.index'));
        }
        return view('admin.products.categories.edit', compact('productCategory'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateproductCategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateProductCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var productCategory $productCategory */
            $productCategory = ProductCategory::find($id);

            if (empty($productCategory)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $productCategory->fill($request_data);
            $productCategory->save();

            Alert::success(trans('productCategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('productCategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete ProductCategory
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $productCategory = ProductCategory::find($id);
            // Delete productCategory
            $productCategory->delete();

            DB::commit();
            Alert::success(trans('productCategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('productCategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('productCategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
