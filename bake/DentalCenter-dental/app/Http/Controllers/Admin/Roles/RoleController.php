<?php

namespace App\Http\Controllers\Admin\Roles;

use App\DataTables\Admin\RoleDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Roles\CreateRoleRequest;
use App\Http\Requests\Admin\Roles\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        // $this->middleware('permission:read_roles|create_roles|update_roles|delete_roles', ['only' => ['index']]);
        // $this->middleware('permission:create_roles', ['only' => ['create', 'store']]);
        // $this->middleware('permission:update_roles', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete_roles', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param RoleDataTable $roleDataTable
     * @return mixed
     */
    public function index(RoleDataTable $roleDataTable)
    {

        return $roleDataTable->render('admin.roles.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.roles.create');
    }

    /**
     * Store Investor
     * @param CreateRoleRequest $request
     * @return RedirectResponse
     */
    public function store(CreateRoleRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $role = Role::create($request_data);
            $role->syncPermissions($request->permissions);

            Alert::success(trans('roles.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('roles.plural'), $exception->getMessage());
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
        /** @var Role $role */
        $role = Role::find($id);


        if (empty($role)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('roles.index'));
        }
        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateRoleRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateRoleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Role $Role */
            $role = Role::find($id);

            if (empty($role)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $role->fill($request_data);
            $role->save();

            Alert::success(trans('roles.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('roles.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Role
     * @param Role $Role
     * @return RedirectResponse
     */
    public function destroy(Role $role, $id)
    {
        DB::beginTransaction();
        try {

            $role = Role::find($id);
            // Delete role
            $role->delete();

            DB::commit();
            Alert::success(trans('roles.plural'), __('lang.deleted_successfully'));
            return redirect()->route('roles.index');

        } catch (\Throwable $th) {
            Alert::error(trans('roles.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
