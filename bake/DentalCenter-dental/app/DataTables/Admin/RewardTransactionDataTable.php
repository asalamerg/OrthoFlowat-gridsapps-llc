<?php

namespace App\DataTables\Admin;

use App\Models\RewardTransaction;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class RewardTransactionDataTable extends DataTable
{
    protected $patientId = null;

    public function forPatient($patientId)
    {
        $this->patientId = $patientId;
        return $this;
    }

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
            ->addColumn('patient_name', function (RewardTransaction $transaction) {
                return $transaction->patient ? $transaction->patient->name : '-';
            })
            ->addColumn('points_display', function (RewardTransaction $transaction) {
                $class = $transaction->points >= 0 ? 'bg-success' : 'bg-danger';
                $prefix = $transaction->points >= 0 ? '+' : '';
                return '<span class="badge ' . $class . '">' . $prefix . $transaction->points . '</span>';
            })
            ->addColumn('type_display', function (RewardTransaction $transaction) {
                $types = [
                    'earn' => ['class' => 'bg-success', 'label' => __('reward_points.types.earn')],
                    'redeem' => ['class' => 'bg-warning', 'label' => __('reward_points.types.redeem')],
                    'adjustment' => ['class' => 'bg-info', 'label' => __('reward_points.types.adjustment')],
                ];
                $type = $types[$transaction->type] ?? ['class' => 'bg-secondary', 'label' => $transaction->type];
                return '<span class="badge ' . $type['class'] . '">' . $type['label'] . '</span>';
            })
            ->addColumn('created_by_name', function (RewardTransaction $transaction) {
                return $transaction->createdBy ? $transaction->createdBy->name : '-';
            })
            ->addColumn('created_at_formatted', function (RewardTransaction $transaction) {
                return $transaction->created_at ? $transaction->created_at->format('Y-m-d H:i') : '-';
            })
            ->rawColumns(['points_display', 'type_display']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param RewardTransaction $model
     * @return Builder
     */
    public function query(RewardTransaction $model)
    {
        $query = $model->newQuery()->with(['patient', 'rewardPoint', 'createdBy']);

        if ($this->patientId) {
            $query->where('patient_id', $this->patientId);
        }

        return $query;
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
        $columns = [
            'id' => new Column(['title' => '#', 'data' => 'id', 'visible' => true, 'printable' => false, 'searchable' => false, 'exporting' => false]),
        ];

        if (!$this->patientId) {
            $columns['patient'] = new Column(['title' => __('reward_points.fields.patient'), 'data' => 'patient_name', 'name' => 'patient.name']);
        }

        $columns['points'] = new Column(['title' => __('reward_points.fields.points'), 'data' => 'points_display', 'name' => 'points']);
        $columns['balance_after'] = new Column(['title' => __('reward_points.fields.balance_after'), 'data' => 'balance_after']);
        $columns['type'] = new Column(['title' => __('reward_points.fields.type'), 'data' => 'type_display', 'name' => 'type']);
        $columns['notes'] = new Column(['title' => __('reward_points.fields.notes'), 'data' => 'notes']);
        $columns['created_by'] = new Column(['title' => __('reward_points.fields.created_by'), 'data' => 'created_by_name', 'name' => 'createdBy.name']);
        $columns['created_at'] = new Column(['title' => __('reward_points.fields.created_at'), 'data' => 'created_at_formatted', 'name' => 'created_at']);

        return $columns;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'reward_transactions_datatable_' . time();
    }
}
