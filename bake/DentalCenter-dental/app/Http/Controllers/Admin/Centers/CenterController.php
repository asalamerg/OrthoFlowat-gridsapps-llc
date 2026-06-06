<?php

namespace App\Http\Controllers\Admin\Centers;

use App\DataTables\Admin\CenterDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Centers\CreateCenterRequest;
use App\Http\Requests\Admin\Centers\UpdateCenterRequest;
use App\Models\Center;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class CenterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_centers|create_centers|update_centers|delete_centers', ['only' => ['index']]);
        $this->middleware('permission:create_centers', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_centers', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_centers', ['only' => ['destroy']]);
    }

    public function index(CenterDataTable $dataTable)
    {
        return $dataTable->render('admin.centers.index');
    }

    public function create()
    {
        return view('admin.centers.create');
    }

    public function store(CreateCenterRequest $request)
    {
        try {
            DB::beginTransaction();
            Center::create($request->validated());
            DB::commit();
            Alert::success(trans('centers.plural'), __('lang.added_successfully'));
            return redirect()->route('centers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('centers.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $center = Center::find($id);
        if (!$center) {
            Alert::error(trans('centers.plural'), __('lang.not_found'));
            return redirect()->route('centers.index');
        }
        return view('admin.centers.edit', compact('center'));
    }

    public function update($id, UpdateCenterRequest $request)
    {
        try {
            DB::beginTransaction();
            $center = Center::findOrFail($id);
            $center->update($request->validated());
            DB::commit();
            Alert::success(trans('centers.plural'), __('lang.updated_successfully'));
            return redirect()->route('centers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('centers.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $center = Center::findOrFail($id);
            $center->delete();
            DB::commit();
            Alert::success(trans('centers.plural'), __('lang.deleted_successfully'));
            return redirect()->route('centers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('centers.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
