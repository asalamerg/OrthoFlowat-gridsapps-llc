<?php

namespace App\Http\Controllers\Admin\Usefullinks;

use App\DataTables\Admin\UsefullinkDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\UsefulLinks\CreateUserfulLinkRequest;
use App\Http\Requests\Admin\UsefulLinks\UpdateUserfulLinkRequest;
use App\Models\UserfulLink;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class UsefullinksController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_usefullinks|create_usefullinks|update_usefullinks|delete_usefullinks', ['only' => ['index']]);
         $this->middleware('permission:create_usefullinks', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_usefullinks', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_usefullinks', ['only' => ['delete']]);
    }


    /**
     * List
     * @param UsefullinkDataTable $usefullinkDataTable
     * @return mixed
     */
    public function index(UsefullinkDataTable $usefullinkDataTable)
    {

        return $usefullinkDataTable->render('admin.usefullinks.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.usefullinks.create');
    }

    /**
     * Store
     * @param CreateUserfulLinkRequest $request
     * @return RedirectResponse
     */
    public function store(CreateUserfulLinkRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $usefullink = UserfulLink::create($request_data);
            Alert::success(trans('usefullinks.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('usefullinks.plural'), $exception->getMessage());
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
        /** @var UserfulLink $usefullink */
        $usefullink = UserfulLink::find($id);


        if (empty($usefullink)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('usefullinks.index'));
        }
        return view('admin.usefullinks.edit', compact('usefullink'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateUserfullinkRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateUserfullinkRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var UserfulLink $usefullink */
            $usefullink = UserfulLink::find($id);

            if (empty($usefullink)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $usefullink->fill($request_data);
            $usefullink->save();

            Alert::success(trans('usefullinks.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('usefullinks.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete usefullink
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $usefullink = UserfulLink::find($id);
            // Delete usefullink
            $usefullink->delete();

            DB::commit();
            Alert::success(trans('usefullinks.plural'), __('lang.deleted_successfully'));
            return redirect()->route('usefullinks.index');

        } catch (\Throwable $th) {
            Alert::error(trans('usefullinks.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    public function menus(){
        return view('admin.settings.menu');
    }

}
