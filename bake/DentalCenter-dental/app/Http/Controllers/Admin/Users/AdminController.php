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


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_admins|create_admins|update_admins|delete_admins', ['only' => ['index']]);
         $this->middleware('permission:create_admins', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_admins', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_admins', ['only' => ['delete']]);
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
        $mapPermission = collect(getPermissionsMap());
        $modules = getAllMolesWithPermissions();
        $user_permissions = [];
        return view('admin.members.users.create', compact('user_permissions', 'mapPermission', 'modules'));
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
            $request_data = $request->except(['_token', 'password','permissions']);

            $request_data['password'] = bcrypt($request->password);
            // Store Data
            $admin = Admin::create($request_data);
            $admin->syncPermissions($request->permissions);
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
        $admin = Admin::doesntHave('roles')->find($id);


        if (empty($admin)) {
            session()->flash('error', __('lang.not_found'));
            return redirect()->back();
        }
        $mapPermission = collect(getPermissionsMap());
        $modules = getAllMolesWithPermissions();
        $user_permissions = $admin->permissions->pluck('name')->toArray();
        return view('admin.members.users.edit', compact('admin', 'user_permissions', 'modules', 'mapPermission'));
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
            $admin = Admin::doesntHave('roles')->find($id);

            if (empty($admin)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except(['_token', 'password','permissions']);
            if ($request->has('password') && $request->password != null)
                $request_data['password'] = bcrypt($request->password);
            $admin->fill($request_data);
            $admin->save();
            $admin->syncPermissions($request->permissions);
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
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $admin = Admin::find($id);
            // Delete admin
            $admin->delete();

            DB::commit();
            Alert::success(trans('admins.plural'), __('lang.deleted_successfully'));
            return redirect()->back();

        } catch (\Throwable $th) {
            Alert::error(trans('admins.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
