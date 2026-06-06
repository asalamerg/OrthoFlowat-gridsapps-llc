<?php

namespace App\DataTables\Admin;

use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class TicketDataTable extends DataTable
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

         $dataTable->editColumn('user_id', function (SupportTicket $ticket) {
             $div_name = $ticket->user ?$ticket->user->name:'---';
             return $div_name;
         });

        $dataTable->addColumn('user_email', function (SupportTicket $ticket) {
            $div_user_email = $ticket->user ?$ticket->user->user_email:'---';
            return $div_user_email;
        });

        return $dataTable->addColumn('action', function (SupportTicket $ticket) {
            return view('admin.tickets.datatables_actions', compact('ticket'));
        })->filterColumn('subject', function ($query, $keyword) {

            $query->whereTranslationLike('subject', '%' . $keyword . '%');
        })->filterColumn('message', function ($query, $keyword) {

            $query->whereTranslationLike('message', '%' . $keyword . '%');
        })->rawColumns(["action", 'subject', 'message']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param SupportTicket $model
     * @return Builder
     */
    public function query(SupportTicket $model)
    {
        return $model->newQuery()->when(request('status'),function ($q){
            return $q->where('status',request('status')); // open,close
        });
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
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"<"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l><"col-sm-12 col-lg-8 ps-xl-75 ps-0"<"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"<"me-1"f>B>>>t<"d-flex justify-content-between mx-2 row mb-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                'pagingType' => 'simple_numbers',
//                'initComplete' => 'function() { $(\'ul.pagination\').addClass(\'flex-wrap\'); }',
                'order' => [[0, 'desc']],
                'buttons' => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh' aria-hidden='true'></i> " . trans('Reload')],

                ],
                //'buttons' => [],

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
            'ticket_number' => new Column(['title' => __('tickets.fields.ticket_number'), 'data' => 'ticket_number']),
            'user_id' => new Column(['title' => __('tickets.fields.user_id'), 'data' => 'user_id']),
            'user_email' => new Column(['title' => __('tickets.fields.user_email'), 'data' => 'user_email']),
            'subject' => new Column(['title' => __('tickets.fields.subject'), 'data' => 'subject']),
            'status' => new Column(['title' => __('tickets.fields.status'), 'data' => 'status']),

        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'tickets_datatable_' . time();
    }
}
