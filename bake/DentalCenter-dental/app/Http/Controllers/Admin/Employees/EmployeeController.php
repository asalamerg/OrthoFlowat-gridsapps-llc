<?php

namespace App\Http\Controllers\Admin\Employees;

use App\DataTables\Admin\EmployeeDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Employees\CreateEmployeeRequest;
use App\Http\Requests\Admin\Employees\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_employees|create_employees|update_employees|delete_employees', ['only' => ['index']]);
         $this->middleware('permission:create_employees', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_employees', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_employees', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param EmployeeDataTable $EmployeeDataTable
     * @return mixed
     */
    public function index(EmployeeDataTable $employeeDataTable)
    {

        return $employeeDataTable->render('admin.employees.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.employees.create');
    }

    /**
     * Store Investor
     * @param CreateEmployeeRequest $request
     * @return RedirectResponse
     */
    public function store(CreateEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $employee = Employee::create($request_data);
            Alert::success(trans('employees.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('employees.plural'), $exception->getMessage());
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
        /** @var Employee $Employee */
        $employee = Employee::find($id);


        if (empty($employee)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('employees.index'));
        }
        return view('admin.employees.edit', compact('employee'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateEmployeeRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Employee $Employee */
            $employee = Employee::find($id);

            if (empty($employee)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $employee->fill($request_data);
            $employee->save();

            Alert::success(trans('employees.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('employees.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Employee
     * @param Employee $Employee
     * @return RedirectResponse
     */
    public function destroy(Employee $employee, $id)
    {
        DB::beginTransaction();
        try {

            $employee = Employee::find($id);
            // Delete employee
            $employee->delete();

            DB::commit();
            Alert::success(trans('employees.plural'), __('lang.deleted_successfully'));
            return redirect()->route('employees.index');

        } catch (\Throwable $th) {
            Alert::error(trans('employees.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
