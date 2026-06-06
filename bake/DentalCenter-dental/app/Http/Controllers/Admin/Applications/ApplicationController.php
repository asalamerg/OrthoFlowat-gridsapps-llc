<?php

namespace App\Http\Controllers\Admin\Applications;

use App\DataTables\Admin\ApplicationDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Applications\CreateApplicationRequest;
use App\Http\Requests\Admin\Applications\UpdateApplicationRequest;
use App\Models\Application;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_applications|create_applications|update_applications|delete_applications', ['only' => ['index']]);
        $this->middleware('permission:create_applications', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_applications', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_applications', ['only' => ['destroy']]);
    }

    public function index(ApplicationDataTable $dataTable)
    {
        return $dataTable->render('admin.applications.index');
    }

    public function create()
    {
        return view('admin.applications.create');
    }

    public function store(CreateApplicationRequest $request)
    {
        try {
            DB::beginTransaction();
            Application::create($request->validated());
            DB::commit();
            Alert::success(trans('applications.plural'), __('lang.added_successfully'));
            return redirect()->route('applications.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('applications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $application = Application::find($id);
        if (!$application) {
            Alert::error(trans('applications.plural'), __('lang.not_found'));
            return redirect()->route('applications.index');
        }
        return view('admin.applications.edit', compact('application'));
    }

    public function update($id, UpdateApplicationRequest $request)
    {
        try {
            DB::beginTransaction();
            $application = Application::findOrFail($id);
            $application->update($request->validated());
            DB::commit();
            Alert::success(trans('applications.plural'), __('lang.updated_successfully'));
            return redirect()->route('applications.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('applications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $application = Application::findOrFail($id);
            $application->delete();
            DB::commit();
            Alert::success(trans('applications.plural'), __('lang.deleted_successfully'));
            return redirect()->route('applications.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('applications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
