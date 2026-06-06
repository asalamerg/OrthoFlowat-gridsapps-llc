<?php

namespace App\DataTables\Admin;

use App\Models\NotificationLog;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class NotificationLogDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable->addColumn('action', function (NotificationLog $log) {
            return view('admin.notification_logs.datatables_actions', compact('log'));
        })->rawColumns(['action']);
    }

    public function query(NotificationLog $model)
    {
        return $model->newQuery()->with(['user', 'application']);
    }

    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['title' => __('lang.action')])
            ->parameters([
                'order' => [[0, 'desc']],
                'responsive' => true,
                'autoWidth' => true,
            ]);
    }

    protected function getColumns()
    {
        return [
            'id'          => new Column(['title' => '#', 'data' => 'id']),
            'user'        => new Column(['title' => __('notifications.fields.user'), 'data' => 'user.name']),
            'application' => new Column(['title' => __('notifications.fields.application'), 'data' => 'application.id']),
            'channel'     => new Column(['title' => __('notifications.fields.channel'), 'data' => 'channel']),
            'message'     => new Column(['title' => __('notifications.fields.message'), 'data' => 'message']),
            'status'      => new Column(['title' => __('notifications.fields.status'), 'data' => 'status']),
            'created_at'  => new Column(['title' => __('notifications.fields.created_at'), 'data' => 'created_at']),
        ];
    }

    protected function filename()
    {
        return 'notification_logs_datatable_' . time();
    }
}
