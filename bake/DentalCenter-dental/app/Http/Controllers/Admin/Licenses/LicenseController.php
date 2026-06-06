<?php

namespace App\Http\Controllers\Admin\Licenses;

use App\DataTables\Admin\LicenseDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Licenses\CreateLicenseRequest;
use App\Http\Requests\Admin\Licenses\UpdateLicenseRequest;
use App\Models\License;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class LicenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_licenses|create_licenses|update_licenses|delete_licenses', ['only' => ['index']]);
        $this->middleware('permission:create_licenses', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_licenses', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_licenses', ['only' => ['destroy']]);
    }

    public function index(LicenseDataTable $dataTable)
    {
        return $dataTable->render('admin.licenses.index');
    }

    public function create()
    {
        return view('admin.licenses.create');
    }

    public function store(CreateLicenseRequest $request)
    {
        try {
            DB::beginTransaction();
            License::create($request->validated());
            DB::commit();
            Alert::success(trans('licenses.plural'), __('lang.added_successfully'));
            return redirect()->route('licenses.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('licenses.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $license = License::find($id);
        if (!$license) {
            Alert::error(trans('licenses.plural'), __('lang.not_found'));
            return redirect()->route('licenses.index');
        }
        return view('admin.licenses.edit', compact('license'));
    }

    public function update($id, UpdateLicenseRequest $request)
    {
        try {
            DB::beginTransaction();
            $license = License::findOrFail($id);
            $license->update($request->validated());
            DB::commit();
            Alert::success(trans('licenses.plural'), __('lang.updated_successfully'));
            return redirect()->route('licenses.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('licenses.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $license = License::findOrFail($id);
            $license->delete();
            DB::commit();
            Alert::success(trans('licenses.plural'), __('lang.deleted_successfully'));
            return redirect()->route('licenses.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('licenses.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
