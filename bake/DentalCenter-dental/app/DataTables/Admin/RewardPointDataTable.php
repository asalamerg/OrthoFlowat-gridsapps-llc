<?php

namespace App\DataTables\Admin;

use App\Models\RewardPoint;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class RewardPointDataTable extends DataTable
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
            ->addColumn('points_display', function (RewardPoint $rewardPoint) {
                $class = $rewardPoint->points >= 0 ? 'bg-success' : 'bg-danger';
                return '<span class="badge ' . $class . '">' . $rewardPoint->points . '</span>';
            })
            ->addColumn('type_display', function (RewardPoint $rewardPoint) {
                $types = [
                    'earn' => ['class' => 'bg-success', 'label' => __('reward_points.types.earn')],
                    'redeem' => ['class' => 'bg-warning', 'label' => __('reward_points.types.redeem')],
                    'adjustment' => ['class' => 'bg-info', 'label' => __('reward_points.types.adjustment')],
                ];
                $type = $types[$rewardPoint->type] ?? ['class' => 'bg-secondary', 'label' => $rewardPoint->type];
                return '<span class="badge ' . $type['class'] . '">' . $type['label'] . '</span>';
            })
            ->addColumn('status', function (RewardPoint $rewardPoint) {
                if ($rewardPoint->is_active) {
                    return '<span class="badge bg-success">' . __('lang.active') . '</span>';
                }
                return '<span class="badge bg-danger">' . __('lang.inactive') . '</span>';
            })
            ->addColumn('action', function (RewardPoint $rewardPoint) {
                return view('admin.reward_points.datatables_actions', compact('rewardPoint'));
            })
            ->rawColumns(['points_display', 'type_display', 'status', 'action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param RewardPoint $model
     * @return Builder
     */
    public function query(RewardPoint $model)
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
            'name' => new Column(['title' => __('reward_points.fields.name'), 'data' => 'name']),
            'points' => new Column(['title' => __('reward_points.fields.points'), 'data' => 'points_display', 'name' => 'points']),
            'type' => new Column(['title' => __('reward_points.fields.type'), 'data' => 'type_display', 'name' => 'type']),
            'status' => new Column(['title' => __('reward_points.fields.status'), 'data' => 'status', 'name' => 'is_active']),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'reward_points_datatable_' . time();
    }
}
