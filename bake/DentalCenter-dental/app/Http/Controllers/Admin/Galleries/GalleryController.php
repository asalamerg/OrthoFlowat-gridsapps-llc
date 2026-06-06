<?php

namespace App\Http\Controllers\Admin\Galleries;

use App\DataTables\Admin\GalleryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Galleries\CreateGalleryRequest;
use App\Http\Requests\Admin\Galleries\UpdateGalleryRequest;
use App\Models\Gallery;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_galleries|create_galleries|update_galleries|delete_galleries', ['only' => ['index']]);
         $this->middleware('permission:create_galleries', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_galleries', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_galleries', ['only' => ['delete']]);
    }


    /**
     * List
     * @param GalleryDataTable $galleryDataTable
     * @return mixed
     */
    public function index(GalleryDataTable $galleryDataTable)
    {

        return $galleryDataTable->render('admin.galleries.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.galleries.create');
    }

    /**
     * Store
     * @param CreateGalleryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateGalleryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $gallery = Gallery::create($request_data);
            Alert::success(trans('galleries.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            dd($exception);
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('galleries.plural'), $exception->getMessage());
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
        /** @var Gallery $gallery */
        $gallery = Gallery::find($id);


        if (empty($gallery)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('galleries.index'));
        }
        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateGalleryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateGalleryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Gallery $gallery */
            $gallery = Gallery::find($id);

            if (empty($gallery)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $gallery->fill($request_data);
            $gallery->save();

            Alert::success(trans('galleries.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('galleries.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Gallery
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $gallery = Gallery::find($id);
            // Delete gallery
            $gallery->delete();

            DB::commit();
            Alert::success(trans('galleries.plural'), __('lang.deleted_successfully'));
            return redirect()->route('galleries.index');

        } catch (\Throwable $th) {
            Alert::error(trans('galleries.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
