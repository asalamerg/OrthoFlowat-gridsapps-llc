<?php

namespace App\DataTables\Admin;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class BlogDataTable extends DataTable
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

         $dataTable->addColumn('category', function (Blog $blog) {
            $div_name = $blog->category ?$blog->category->name:'---';
            return $div_name;
        });

        $dataTable->editColumn('image', function (Blog $blog) {

            $photo = $blog->image;
            return view('includes.lazy_photo', compact('photo'));
        });


        $dataTable->editColumn('status', function (Blog $blog) {

            $value = $blog->status;
            return view('includes.datatables_column_bool', compact('value'));
        });

        return $dataTable->addColumn('action', function (Blog $blog) {
            return view('admin.blogs.datatables_actions', compact('blog'));
        })->filterColumn('title', function ($query, $keyword) {

            $query->whereTranslationLike('title', '%' . $keyword . '%');

        })->rawColumns(["action", 'title', 'image','status']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param BlogDataTable $model
     * @return Builder
     */
    public function query(Blog $model)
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
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"<"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l><"col-sm-12 col-lg-8 ps-xl-75 ps-0"<"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"<"me-1"f>B>>>t<"d-flex justify-content-between mx-2 row mb-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                'pagingType' => 'simple_numbers',
//                'initComplete' => 'function() { $(\'ul.pagination\').addClass(\'flex-wrap\'); }',
                'order' => [[0, 'desc']],
                'buttons' => [
                    ['extend' => 'print', 'className'=> 'btn btn-primary', 'text'=> "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className'=> 'btn btn-info', 'text'=>"<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className'=> 'btn btn-info', 'text'=>"<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className'=> 'btn btn-info', 'text'=> "<i class='fa fa-refresh' aria-hidden='true'></i> " . trans('Reload')],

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
            'title' => new Column(['title' => __('blogs.fields.title'), 'data' => 'title']),
            'image' => new Column(['title' => __('blogs.fields.image'), 'data' => 'image']),
            'order' => new Column(['title' => __('blogs.fields.order'), 'data' => 'order']),
            'publish_date' => new Column(['title' => __('blogs.fields.publish_date'), 'data' => 'publish_date']),
            'category' => new Column(['title' => __('blogs.fields.category'), 'data' => 'category']),
            'status' => new Column(['title' => __('blogs.fields.status'), 'data' => 'status']),

        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'blogs_datatable_' . time();
    }
}
