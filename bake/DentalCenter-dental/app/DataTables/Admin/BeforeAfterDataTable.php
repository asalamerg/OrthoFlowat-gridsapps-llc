<?php

namespace App\DataTables\Admin;

use App\Models\BeforeAfter;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class BeforeAfterDataTable extends DataTable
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



        $dataTable->editColumn('image_before', function (BeforeAfter $beforeAfter) {
            $photo = $beforeAfter->image_before;
            if ($photo) {
                return '<div class="img-profile"><img src="' . $photo . '" width="100px" style="max-height:80px;object-fit:cover;" onerror="this.style.display=\'none\'" alt="image"></div>';
            }
            return '';
        });

        $dataTable->editColumn('image_after', function (BeforeAfter $beforeAfter) {
            $photo = $beforeAfter->image_after;
            if ($photo) {
                return '<div class="img-profile"><img src="' . $photo . '" width="100px" style="max-height:80px;object-fit:cover;" onerror="this.style.display=\'none\'" alt="image"></div>';
            }
            return '';
        });

        $dataTable->editColumn('status', function (BeforeAfter $beforeAfter) {
            return $beforeAfter->status ? '<span class="badge badge-success">' . __('lang.active') . '</span>' : '<span class="badge badge-danger">' . __('lang.inactive') . '</span>';
        });

        $dataTable->editColumn('visibility', function (BeforeAfter $beforeAfter) {
            $class = $beforeAfter->visibility == 'public' ? 'success' : ($beforeAfter->visibility == 'private' ? 'warning' : 'danger');
            return '<span class="badge badge-' . $class . '">' . __('before_afters.fields.' . $beforeAfter->visibility) . '</span>';
        });

        $dataTable->addColumn('service', function (BeforeAfter $beforeAfter) {
            return $beforeAfter->service ? $beforeAfter->service->title : '-';
        });

        $dataTable->addColumn('doctor', function (BeforeAfter $beforeAfter) {
            return $beforeAfter->doctor ? $beforeAfter->doctor->name : '-';
        });

        return $dataTable->addColumn('action', function (BeforeAfter $beforeAfter) {
            return view('admin.before_afters.datatables_actions', compact('beforeAfter'));
        })->filterColumn('title', function ($query, $keyword) {

            $query->whereTranslationLike('title', '%' . $keyword . '%');

        })->rawColumns(["action", 'title', 'image_before', 'image_after', 'status', 'visibility', 'service', 'doctor']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param BeforeAfterDataTable $model
     * @return Builder
     */
    public function query(BeforeAfter $model)
    {
        return $model->newQuery()->with(['service', 'doctor', 'translations']);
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
            'title' => new Column(['title' => __('before_afters.fields.title'), 'data' => 'title']),
            'service' => new Column(['title' => __('before_afters.fields.service_id'), 'data' => 'service', 'name' => 'service.translations.title']),
            'doctor' => new Column(['title' => __('before_afters.fields.doctor_id'), 'data' => 'doctor', 'name' => 'doctor.name']),
            'visibility' => new Column(['title' => __('before_afters.fields.visibility'), 'data' => 'visibility']),
            'status' => new Column(['title' => __('before_afters.fields.status'), 'data' => 'status']),

        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'before_afters_datatable_' . time();
    }
}
