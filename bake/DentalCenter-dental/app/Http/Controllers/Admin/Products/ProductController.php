<?php

namespace App\Http\Controllers\Admin\Products;

use App\DataTables\Admin\ProductDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Products\CreateProductRequest;
use App\Http\Requests\Admin\Products\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_products|create_products|update_products|delete_products', ['only' => ['index']]);
         $this->middleware('permission:create_products', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_products', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_products', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ProductDataTable $productDataTable
     * @return mixed
     */
    public function index(ProductDataTable $productDataTable)
    {

        return $productDataTable->render('admin.products.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.products.create');
    }

    /**
     * Store
     * @param CreateProductRequest $request
     * @return RedirectResponse
     */
    public function store(CreateProductRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $product = Product::create($request_data);
            Alert::success(trans('products.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('products.plural'), $exception->getMessage());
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
        /** @var Product $Product */
        $product = Product::find($id);


        if (empty($product)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('products.index'));
        }
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateProductRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateProductRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Product $Product */
            $product = Product::find($id);

            if (empty($product)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $product->fill($request_data);
            $product->save();

            Alert::success(trans('products.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('products.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete product
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $product = Product::find($id);
            // Delete product
            $product->delete();

            DB::commit();
            Alert::success(trans('products.plural'), __('lang.deleted_successfully'));
            return redirect()->route('products.index');

        } catch (\Throwable $th) {
            Alert::error(trans('products.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
