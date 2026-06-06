<?php

namespace App\DataTables\Admin\EBook;

use App\Models\EBook\BookPage;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class BookPageDataTable extends DataTable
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


        $dataTable->editColumn('is_active', function (BookPage $book_page) {

            $value = $book_page->is_active;
            return view('includes.datatables_column_bool', compact('value'));
        });

        $dataTable->editColumn('photo_file', function (BookPage $book_page) {

            $photo = $book_page->photo_file;
            return view('includes.lazy_photo', compact('photo'));
        });

        return $dataTable->addColumn('action', function (BookPage $book_page) {
            return view('admin.e-books.book_pages.datatables_actions', compact('book_page'));
        })->filterColumn('title', function ($query, $keyword) {

            $query->whereTranslationLike('title', '%' . $keyword . '%');

        })->filterColumn('description', function ($query, $keyword) {

            $query->whereTranslationLike('description', '%' . $keyword . '%');

        })->rawColumns(["action", 'title','description', 'is_active']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param BookPage $model
     * @return Builder
     */
    public function query(BookPage $model)
    {
        $lesson_id = \request('lesson_id');
        return $model->newQuery() ->where('lesson_id', $lesson_id)
            ->orderBy('sort');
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
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('lang.EXPORT_CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('lang.EXPORT_Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh' ></i> " . trans('lang.reload')],

                ],
                //'buttons' => [],

                'drawCallback' => 'function() { lazyLoadInstance.update();}',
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
            'title' => new Column(['title' => __('EBook/book_pages.fields.title'), 'data' => 'title']),
            'description' => new Column(['title' => __('EBook/book_pages.fields.description'), 'data' => 'description']),
            'photo_file' => new Column(['title' => __('EBook/book_pages.fields.photo_file'), 'data' => 'photo_file']),
            'page_index' => new Column(['title' => __('EBook/book_pages.fields.page_index'), 'data' => 'page_index']),
            'sort' => new Column(['title' => __('EBook/book_pages.fields.sort'), 'data' => 'sort']),
            'is_active' => new Column(['title' => __('EBook/book_pages.fields.is_active'), 'data' => 'is_active']),

        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'book_pages_datatable_' . time();
    }
}
