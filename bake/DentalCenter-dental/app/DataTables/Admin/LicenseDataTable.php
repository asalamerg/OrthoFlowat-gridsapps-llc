<?php

namespace App\DataTables\Admin;

use App\Models\License;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class LicenseDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable->addColumn('action', function (License $license) {
            return view('admin.licenses.datatables_actions', compact('license'));
        })->rawColumns(['action']);
    }

    public function query(License $model)
    {
        return $model->newQuery()->with('application');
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
            'application' => new Column(['title' => __('licenses.fields.application'), 'data' => 'application.id']),
            'license_no'  => new Column(['title' => __('licenses.fields.license_no'), 'data' => 'license_no']),
            'issued_at'   => new Column(['title' => __('licenses.fields.issued_at'), 'data' => 'issued_at']),
            'expires_at'  => new Column(['title' => __('licenses.fields.expires_at'), 'data' => 'expires_at']),
            'status'      => new Column(['title' => __('licenses.fields.status'), 'data' => 'status']),
        ];
    }

    protected function filename()
    {
        return 'licenses_datatable_' . time();
    }
}
