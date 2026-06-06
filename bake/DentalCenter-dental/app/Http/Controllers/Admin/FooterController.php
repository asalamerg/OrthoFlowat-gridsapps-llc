<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\FooterDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Footers\CreateFooterRequest;
use App\Http\Requests\Admin\Footers\UpdateFooterRequest;
use App\Models\Footer;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class FooterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_footers|create_footers|update_footers|delete_footers', ['only' => ['index']]);
         $this->middleware('permission:create_footers', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_footers', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_footers', ['only' => ['delete']]);
    }


    /**
     * List
     * @param FooterDataTable $footerDataTable
     * @return mixed
     */
    public function index(FooterDataTable $footerDataTable)
    {

        return $footerDataTable->render('admin.footers.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.footers.create');
    }

    /**
     * Store
     * @param CreateFooterRequest $request
     * @return RedirectResponse
     */
    public function store(CreateFooterRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $footer = Footer::create($request_data);
            Alert::success(trans('footers.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('footers.plural'), $exception->getMessage());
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
        /** @var Footer $footer */
        $footer = Footer::find($id);


        if (empty($footer)) {
            session()->flash('error', __('lang.not_found'));
            return view('admin.footers.edit', compact('footer'));
        }
        return view('admin.footers.edit', compact('footer'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateFooterRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateFooterRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Footer $footer */
            $footer = Footer::find($id);

            if (empty($footer)) {
                session()->flash('error', __('lang.not_found'));
                return view('admin.footers.edit', compact('footer'));
            }

            $request_data = $request->except('_token');

            $footer->fill($request_data);
            $footer->save();

            Alert::success(trans('footers.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return view('admin.footers.edit', compact('footer'));
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('footers.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete footer
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $footer = Footer::find($id);
            // Delete footer
            $footer->delete();

            DB::commit();
            Alert::success(trans('footers.plural'), __('lang.deleted_successfully'));
            return view('admin.footers.edit', compact('footer'));

        } catch (\Throwable $th) {
            Alert::error(trans('footers.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
