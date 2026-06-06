<?php

namespace App\Http\Controllers\Admin\Galleries;

use App\DataTables\Admin\GallerycategoryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Galleries\Categories\CreateGallerycategoryRequest;
use App\Http\Requests\Admin\Galleries\Categories\UpdateGallerycategoryRequest;
use App\Models\GallaryCategory;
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
         $this->middleware('permission:read_gallerycategories|create_gallerycategories|update_gallerycategories|delete_gallerycategories', ['only' => ['index']]);
         $this->middleware('permission:create_gallerycategories', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_gallerycategories', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_gallerycategories', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param GallerycategoryDataTable $gallerycategoryDataTable
     * @return mixed
     */
    public function index(GallerycategoryDataTable $gallerycategoryDataTable)
    {

        return $gallerycategoryDataTable->render('admin.galleries.categories.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.galleries.categories.create');
    }

    /**
     * Store Investor
     * @param CreateGallerycategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateGallerycategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $gallerycategory = GallaryCategory::create($request_data);
            Alert::success(trans('gallerycategories.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('gallerycategories.plural'), $exception->getMessage());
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
        /** @var GallaryCategory $gallerycategory */
        $gallerycategory = GallaryCategory::find($id);


        if (empty($gallerycategory)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('gallerycategories.index'));
        }
        return view('admin.galleries.categories.edit', compact('gallerycategory'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateGallerycategoryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateGallerycategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var GallaryCategory $Gallerycategory */
            $gallerycategory = GallaryCategory::find($id);

            if (empty($gallerycategory)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $gallerycategory->fill($request_data);
            $gallerycategory->save();

            Alert::success(trans('gallerycategories.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('gallerycategories.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete GallaryCategory
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $gallerycategory = GallaryCategory::find($id);
            // Delete gallerycategory
            $gallerycategory->delete();

            DB::commit();
            Alert::success(trans('gallerycategories.plural'), __('lang.deleted_successfully'));
            return redirect()->route('gallerycategories.index');

        } catch (\Throwable $th) {
            Alert::error(trans('gallerycategories.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
