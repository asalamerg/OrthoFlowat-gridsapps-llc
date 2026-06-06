<?php

namespace App\Http\Controllers\Admin\Pages;

use App\DataTables\Admin\PageDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Pages\CreatePageRequest;
use App\Http\Requests\Admin\Pages\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_pages|create_pages|update_pages|delete_pages', ['only' => ['index']]);
         $this->middleware('permission:create_pages', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_pages', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_pages', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param PageDataTable $PageDataTable
     * @return mixed
     */
    public function index(PageDataTable $pageDataTable)
    {

        return $pageDataTable->render('admin.settings.pages.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.settings.pages.create');
    }

    /**
     * Store Investor
     * @param CreatePageRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePageRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $page = Page::create($request_data);
            Alert::success(trans('pages.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('pages.plural'), $exception->getMessage());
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
        /** @var Page $Page */
        $page = Page::find($id);


        if (empty($page)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('pages.index'));
        }
        return view('admin.settings.pages.edit', compact('page'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdatePageRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdatePageRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Page $Page */
            $page = Page::find($id);

            if (empty($page)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $page->fill($request_data);
            $page->save();

            Alert::success(trans('pages.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('pages.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Page
     * @param Page $Page
     * @return RedirectResponse
     */
    public function destroy(Page $page, $id)
    {
        DB::beginTransaction();
        try {

            $page = Page::find($id);
            // Delete page
            $page->delete();

            DB::commit();
            Alert::success(trans('pages.plural'), __('lang.deleted_successfully'));
            return redirect()->route('pages.index');

        } catch (\Throwable $th) {
            Alert::error(trans('pages.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
