<?php

namespace App\DataTables\Admin;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class PatientDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('total_points', function (Patient $patient) {
                return '<span class="badge bg-success">' . $patient->total_points . '</span>';
            })
            ->addColumn('action', function (Patient $patient) {
                return view('admin.patients.datatables_actions', compact('patient'));
            })
            ->rawColumns(['total_points', 'action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param Patient $model
     * @return Builder
     */
    public function query(Patient $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        $default_lang = app()->getLocale();
        $lang_json = $default_lang == "ar" ? 'Arabic.json' : 'English.json';

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => 'auto', 'printable' => true, 'searchable' => true, 'exporting' => true, 'title' => __('lang.action')])
            ->parameters([
                    'stateSave' => false,
                    'responsive' => true,
                    "autoWidth" => true,
                    'orderable' => true,
                    'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"<"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l><"col-sm-12 col-lg-8 ps-xl-75 ps-0"<"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"<"me-1"f>B>>><t<"d-flex justify-content-between mx-2 row mb-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    'pagingType' => 'simple_numbers',
                    'order' => [[0, 'desc']],
                    'buttons' => [
                        ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                        ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                        ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                        ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh' aria-hidden='true'></i> " . trans('Reload')],
                    ],
                    'drawCallback' => 'function() { lazyLoadInstance.update(); }',
                    'language' => [
                        'url' => url("//cdn.datatables.net/plug-ins/1.10.12/i18n/{$lang_json}"),
                    ],
                ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            'id' => new Column(['title' => '#', 'data' => 'id', 'visible' => true, 'printable' => false, 'searchable' => false, 'exporting' => false]),
            'name' => new Column(['title' => __('patients.fields.name'), 'data' => 'name']),
            'phone' => new Column(['title' => __('patients.fields.phone'), 'data' => 'phone']),
            'email' => new Column(['title' => __('patients.fields.email'), 'data' => 'email']),
            'total_points' => new Column(['title' => __('patients.fields.total_points'), 'data' => 'total_points']),
            'status' => new Column(['title' => __('patients.fields.status'), 'data' => 'status']),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'patients_datatable_' . time();
    }
}
