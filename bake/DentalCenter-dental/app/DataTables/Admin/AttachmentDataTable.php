<?php

namespace App\DataTables\Admin;

use App\Models\Attachment;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class AttachmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->addColumn(
                'action',
                fn(Attachment $attachment) =>
                view('admin.attachments.datatables_actions', compact('attachment'))
            )->rawColumns(['action']);
    }

    public function query(Attachment $model)
    {
        return $model->newQuery()->with(['user', 'card']);
    }
    public function html()
    {
        $default_lang = app()->getLocale();
        $lang_json = $default_lang === "ar" ? 'Arabic.json' : 'English.json';

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => 'auto', 'title' => __('lang.action')])
            ->parameters([
                'responsive' => true,
                'autoWidth' => true,
                'order' => [[0, 'desc']],
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"
                            <"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l>
                            <"col-sm-12 col-lg-8 ps-xl-75 ps-0"
                                <"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"
                                    <"me-1"f>B
                                >
                            >
                        >
                        t
                        <"d-flex justify-content-between mx-2 row mb-1"
                            <"col-sm-12 col-md-6"i>
                            <"col-sm-12 col-md-6"p>
                        >',
                'buttons' => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh'></i> " . trans('Reload')],
                ],
                'language' => [
                    'url' => url("//cdn.datatables.net/plug-ins/1.10.12/i18n/{$lang_json}"),
                ],
            ]);
    }

    protected function getColumns()
    {
        return [
            'id' => new Column(['title' => '#', 'data' => 'id']),
            'filename' => new Column(['title' => 'Filename', 'data' => 'filename']),
            'path' => new Column(['title' => 'Path', 'data' => 'path']),
            'user' => new Column(['title' => 'Uploader', 'data' => 'user.name']),
            'card' => new Column(['title' => 'Card', 'data' => 'card.title']),
        ];
    }

    protected function filename()
    {
        return 'attachments_datatable_' . time();
    }
}
