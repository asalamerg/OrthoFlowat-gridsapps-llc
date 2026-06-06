<?php

namespace App\DataTables\Admin;

use App\Models\Application;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ApplicationDataTable extends DataTable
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
            ->addColumn('action', function (Application $application) {
                return view('admin.applications.datatables_actions', compact('application'));
            })
            ->editColumn('status', function (Application $application) {
                return view('admin.applications.status_badge', compact('application'))->render();
            })
            ->editColumn('user', function (Application $application) {
                return optional($application->user)->name ?? '-';
            })
            ->editColumn('center', function (Application $application) {
                return optional($application->center)->name ?? '-';
            })
            ->rawColumns(['action', 'status']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param Application $model
     * @return Builder
     */
    public function query(Application $model)
    {
        return $model->newQuery()->with(['user', 'center']);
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
            ->addAction(['width' => 'auto', 'title' => __('lang.action')])
            ->parameters([
                'stateSave'   => false,
                'responsive'  => true,
                'autoWidth'   => true,
                'orderable'   => true,
                'dom'         => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"
                                    <"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l>
                                    <"col-sm-12 col-lg-8 ps-xl-75 ps-0"
                                        <"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"
                                            <"me-1"f>B
                                        >
                                    >
                                  >t
                                  <"d-flex justify-content-between mx-2 row mb-1"
                                    <"col-sm-12 col-md-6"i>
                                    <"col-sm-12 col-md-6"p>
                                  >',
                'pagingType'  => 'simple_numbers',
                'order'       => [[0, 'desc']],
                'buttons'     => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh'></i> " . trans('Reload')],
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
            'id'         => new Column(['title' => '#', 'data' => 'id', 'searchable' => false]),
            //'user'       => new Column(['title' => __('applications.fields.user'), 'data' => 'user']),
            'center'     => new Column(['title' => __('applications.fields.center'), 'data' => 'center']),
            'type'       => new Column(['title' => __('applications.fields.type'), 'data' => 'type']),
            'status'     => new Column(['title' => __('applications.fields.status'), 'data' => 'status']),
            'created_at' => new Column(['title' => __('applications.fields.created_at'), 'data' => 'created_at']),
        ];
    }


    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'applications_datatable_' . time();
    }
}
