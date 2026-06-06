<?php

namespace App\DataTables\Admin;

use App\Models\Survey;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class SurveyDataTable extends DataTable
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

        $dataTable->addColumn('status_badge', function (Survey $survey) {
            return $survey->getStatusBadge();
        });

        $dataTable->addColumn('responses_count', function (Survey $survey) {
            $completed = $survey->completed_responses_count ?? 0;
            $total = $survey->responses_count ?? 0;
            return "<span class='badge badge-info'>{$completed} / {$total}</span>";
        });

        $dataTable->addColumn('questions_count', function (Survey $survey) {
            $count = $survey->questions_count ?? 0;
            return "<span class='badge badge-secondary text-white'>{$count}</span>";
        });

        $dataTable->editColumn('created_at', function (Survey $survey) {
            return $survey->created_at->format('Y-m-d H:i');
        });

        return $dataTable->addColumn('action', function (Survey $survey) {
            return view('admin.surveys.datatables_actions', compact('survey'));
        })->filterColumn('title', function ($query, $keyword) {
            $query->where('title', 'like', '%' . $keyword . '%');
        })->rawColumns(['action', 'status_badge', 'responses_count', 'questions_count']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param Survey $model
     * @return Builder
     */
    public function query(Survey $model)
    {
        return $model->newQuery()
            ->withCount(['questions', 'responses', 'completedResponses'])
            ->latest();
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
            'title' => new Column(['title' => __('surveys.fields.title'), 'data' => 'title']),
            'slug' => new Column(['title' => __('Slug'), 'data' => 'slug']),
            'status_badge' => new Column(['title' => __('surveys.fields.status'), 'data' => 'status_badge', 'searchable' => false, 'orderable' => false]),
            'questions_count' => new Column(['title' => __('surveys.questions'), 'data' => 'questions_count', 'searchable' => false]),
            'responses_count' => new Column(['title' => __('surveys.responses'), 'data' => 'responses_count', 'searchable' => false]),
            'created_at' => new Column(['title' => __('lang.created_at'), 'data' => 'created_at']),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'surveys_datatable_' . time();
    }
}
