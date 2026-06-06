<?php

namespace App\Http\Controllers\Admin\Users;

use App\DataTables\Admin\AdminDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Users\CreateAdminRequest;
use App\Http\Requests\Admin\Users\UpdateAdminRequest;
use App\Models\Admin;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware('permission:read_admins|create_admins|update_admins|delete_admins', ['only' => ['index']]);
        // $this->middleware('permission:create_admins', ['only' => ['create', 'store']]);
        // $this->middleware('permission:update_admins', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete_admins', ['only' => ['delete']]);
    }


    /**
     * List
     * @param AdminDataTable $adminDataTable
     * @return mixed
     */
    public function index(AdminDataTable $adminDataTable)
    {

        return $adminDataTable->render('admin.members.users.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.members.users.create');
    }

    /**
     * Store
     * @param CreateadminRequest $request
     * @return RedirectResponse
     */
    public function store(CreateAdminRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $admin = Admin::create($request_data);
            Alert::success(trans('admins.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('admins.plural'), $exception->getMessage());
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
        /** @var admin $admin */
        $admin = Admin::find($id);


        if (empty($admin)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('users.index'));
        }
        return view('admin.members.users.edit', compact('admin'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateadminRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateAdminRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var admin $admin */
            $admin = Admin::find($id);

            if (empty($admin)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $admin->fill($request_data);
            $admin->save();

            Alert::success(trans('admins.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('admins.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete admin
     * @param admin $admin
     * @return RedirectResponse
     */
    public function destroy(Admin $admin, $id)
    {
        DB::beginTransaction();
        try {

            $admin = Admin::find($id);
            // Delete admin
            $admin->delete();

            DB::commit();
            Alert::success(trans('admins.plural'), __('lang.deleted_successfully'));
            return redirect()->route('users.index');

        } catch (\Throwable $th) {
            Alert::error(trans('admins.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
