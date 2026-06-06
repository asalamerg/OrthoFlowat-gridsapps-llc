<?php

namespace App\Http\Controllers\Admin\Activities;

use App\DataTables\Admin\ActivityDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Activities\CreateActivityRequest;
use App\Http\Requests\Admin\Activities\UpdateActivityRequest;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_activities|create_activities|update_activities|delete_activities', ['only' => ['index']]);
        $this->middleware('permission:create_activities', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_activities', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_activities', ['only' => ['destroy']]);
    }

    public function index(ActivityDataTable $activityDataTable)
    {
        return $activityDataTable->render('admin.activities.index');
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(CreateActivityRequest $request)
    {
        try {
            DB::beginTransaction();

            Activity::create($request->except('_token'));

            Alert::success(trans('activities.plural'), __('lang.added_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('activities.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $activity = Activity::find($id);

        if (!$activity) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('activities.index'));
        }

        return view('admin.activities.edit', compact('activity'));
    }

    public function update($id, UpdateActivityRequest $request)
    {
        try {
            DB::beginTransaction();

            $activity = Activity::find($id);

            if (!$activity) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $activity->fill($request->except('_token'))->save();

            Alert::success(trans('activities.plural'), __('lang.updated_successfully'));

            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('activities.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $activity = Activity::find($id);
            $activity->delete();

            DB::commit();
            Alert::success(trans('activities.plural'), __('lang.deleted_successfully'));
            return redirect()->route('activities.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error(trans('activities.plural'), $th->getMessage());
            return redirect()->back();
        }
    }
}
