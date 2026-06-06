<?php

namespace App\DataTables\Admin;

use App\Models\Payment;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class PaymentDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable->addColumn('action', function (Payment $payment) {
            return view('admin.payments.datatables_actions', compact('payment'));
        })->rawColumns(['action']);
    }

    public function query(Payment $model)
    {
        return $model->newQuery()->with('invoice');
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
            'id'            => new Column(['title' => '#', 'data' => 'id']),
            'invoice'       => new Column(['title' => __('payments.fields.invoice'), 'data' => 'invoice.id']),
            'provider'      => new Column(['title' => __('payments.fields.provider'), 'data' => 'provider']),
            'transaction_id'=> new Column(['title' => __('payments.fields.transaction_id'), 'data' => 'transaction_id']),
            'status'        => new Column(['title' => __('payments.fields.status'), 'data' => 'status']),
            'created_at'    => new Column(['title' => __('payments.fields.created_at'), 'data' => 'created_at']),
        ];
    }

    protected function filename()
    {
        return 'payments_datatable_' . time();
    }
}
