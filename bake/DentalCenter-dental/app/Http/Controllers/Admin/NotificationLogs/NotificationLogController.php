<?php

namespace App\Http\Controllers\Admin\NotificationLogs;

use App\DataTables\Admin\NotificationLogDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NotificationLogs\CreateNotificationLogRequest;
use App\Http\Requests\Admin\NotificationLogs\UpdateNotificationLogRequest;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class NotificationLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_notifications|create_notifications|update_notifications|delete_notifications', ['only' => ['index']]);
        $this->middleware('permission:create_notifications', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_notifications', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_notifications', ['only' => ['destroy']]);
    }

    public function index(NotificationLogDataTable $dataTable)
    {
        return $dataTable->render('admin.notification_logs.index');
    }

    public function create()
    {
        return view('admin.notification_logs.create');
    }

    public function store(CreateNotificationLogRequest $request)
    {
        try {
            DB::beginTransaction();
            NotificationLog::create($request->validated());
            DB::commit();
            Alert::success(trans('notifications.plural'), __('lang.added_successfully'));
            return redirect()->route('notification_logs.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('notifications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $log = NotificationLog::find($id);
        if (!$log) {
            Alert::error(trans('notifications.plural'), __('lang.not_found'));
            return redirect()->route('notification_logs.index');
        }
        return view('admin.notification_logs.edit', compact('log'));
    }

    public function update($id, UpdateNotificationLogRequest $request)
    {
        try {
            DB::beginTransaction();
            $log = NotificationLog::findOrFail($id);
            $log->update($request->validated());
            DB::commit();
            Alert::success(trans('notifications.plural'), __('lang.updated_successfully'));
            return redirect()->route('notification_logs.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('notifications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $log = NotificationLog::findOrFail($id);
            $log->delete();
            DB::commit();
            Alert::success(trans('notifications.plural'), __('lang.deleted_successfully'));
            return redirect()->route('notification_logs.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(trans('notifications.plural'), $e->getMessage());
            return redirect()->back();
        }
    }
}
