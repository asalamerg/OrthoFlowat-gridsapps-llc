<?php

namespace App\DataTables\Admin;

use App\Models\Center;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class CenterDataTable extends DataTable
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

        return $dataTable->addColumn('action', function (Center $center) {
            return view('admin.centers.datatables_actions', compact('center'));
        })->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param Center $model
     * @return Builder
     */
    public function query(Center $model)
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
            ->addAction(['width' => 'auto', 'title' => __('lang.action')])
            ->parameters([
                'stateSave' => false,
                'responsive' => true,
                'autoWidth' => true,
                'orderable' => true,
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"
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
                'pagingType' => 'simple_numbers',
                'order' => [[0, 'desc']],
                'buttons' => [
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
            'id' => new Column([
                'title' => '#',
                'data' => 'id',
                'searchable' => false,
                'orderable' => true
            ]),

            'name' => new Column([
                'title' => __('centers.fields.name'),
                'data' => 'name'
            ]),

            'legal_form' => new Column([
                'title' => __('centers.fields.legal_form'),
                'data' => 'legal_form'
            ]),

            'registration_no' => new Column([
                'title' => __('centers.fields.registration_no'),
                'data' => 'registration_no'
            ]),

            'tax_no' => new Column([
                'title' => __('centers.fields.tax_no'),
                'data' => 'tax_no'
            ]),

            'address' => new Column([
                'title' => __('centers.fields.address'),
                'data' => 'address'
            ]),

            'employees_count' => new Column([
                'title' => __('centers.fields.employees_count'),
                'data' => 'employees_count'
            ]),

            'status' => new Column([
                'title' => __('centers.fields.status'),
                'data' => 'status'
            ]),
        ];
    }


    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'centers_datatable_' . time();
    }
}
