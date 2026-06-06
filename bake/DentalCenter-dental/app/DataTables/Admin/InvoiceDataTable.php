<?php

namespace App\DataTables\Admin;

use App\Models\Invoice;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class InvoiceDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable->addColumn('action', function (Invoice $invoice) {
            return view('admin.invoices.datatables_actions', compact('invoice'));
        })->rawColumns(['action']);
    }

    public function query(Invoice $model)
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
                'pagingType' => 'simple_numbers',
            ]);
    }

    protected function getColumns()
    {
        return [
            'id'          => new Column(['title' => '#', 'data' => 'id']),
            'application' => new Column(['title' => __('invoices.fields.application'), 'data' => 'application.id']),
            'amount'      => new Column(['title' => __('invoices.fields.amount'), 'data' => 'amount']),
            'currency'    => new Column(['title' => __('invoices.fields.currency'), 'data' => 'currency']),
            'status'      => new Column(['title' => __('invoices.fields.status'), 'data' => 'status']),
            'created_at'  => new Column(['title' => __('invoices.fields.created_at'), 'data' => 'created_at']),
        ];
    }

    protected function filename()
    {
        return 'invoices_datatable_' . time();
    }
}
