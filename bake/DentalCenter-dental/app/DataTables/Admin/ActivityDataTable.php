<?php

namespace App\DataTables\Admin;

use App\Models\Activity;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ActivityDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('action', function (Activity $activity) {
                return view('admin.activities.datatables_actions', compact('activity'));
            })
            ->rawColumns(['action']);
    }

    public function query(Activity $model)
    {
        return $model->newQuery()->with(['contact', 'employee']);
    }

    public function html()
    {
        $default_lang = app()->getLocale();
        $lang_json = $default_lang === "ar" ? 'Arabic.json' : 'English.json';

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => 'auto', 'title' => __('lang.action')])
            ->parameters([
                'responsive' => true,
                'autoWidth' => true,
                'order' => [[0, 'desc']],
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"
                            <"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l>
                            <"col-sm-12 col-lg-8 ps-xl-75 ps-0"
                                <"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"
                                    <"me-1"f>B
                                >
                            >
                        >
                        t
                        <"d-flex justify-content-between mx-2 row mb-1"
                            <"col-sm-12 col-md-6"i>
                            <"col-sm-12 col-md-6"p>
                        >',
                'buttons' => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh'></i> " . trans('Reload')],
                ],
                'language' => [
                    'url' => url("//cdn.datatables.net/plug-ins/1.10.12/i18n/{$lang_json}"),
                ],
            ]);
    }

    protected function getColumns()
    {
        return [
            'id' => new Column(['title' => '#', 'data' => 'id']),
            'activity_type' => new Column(['title' => __('activities.fields.activity_type'), 'data' => 'activity_type']),
            'subject' => new Column(['title' => __('activities.fields.subject'), 'data' => 'subject']),
            'activity_date' => new Column(['title' => __('activities.fields.activity_date'), 'data' => 'activity_date']),
            'contact' => new Column([
                'title' => __('activities.fields.contact'),
                'data' => 'contact.name',
                'defaultContent' => ''
            ]),
            'employee' => new Column([
                'title' => __('activities.fields.employee'),
                'data' => 'employee.name',
                'defaultContent' => ''
            ]),
            'status' => new Column(['title' => __('activities.fields.status'), 'data' => 'status']),
        ];
    }

    protected function filename()
    {
        return 'activities_datatable_' . time();
    }
}
