<?php

namespace App\DataTables\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class TestimonialDataTable extends DataTable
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


        $dataTable->editColumn('image', function (Testimonial $testimonial) {

            $photo = $testimonial->image;
            return view('includes.lazy_photo', compact('photo'));
        });

        $dataTable->editColumn('status', function (Testimonial $testimonial) {
            $color = 'primary';
            if ($testimonial->status == 'approved') $color = 'success';
            if ($testimonial->status == 'rejected') $color = 'danger';
            return '<span class="badge badge-light-' . $color . '">' . ucfirst($testimonial->status) . '</span>';
        });

        $dataTable->editColumn('featured', function (Testimonial $testimonial) {
            $color = $testimonial->featured ? 'success' : 'secondary';
            $text = $testimonial->featured ? __('lang.yes') : __('lang.no');
            return '<span class="badge badge-light-' . $color . '">' . $text . '</span>';
        });

        $dataTable->editColumn('service_id', function (Testimonial $testimonial) {
            return $testimonial->service ? $testimonial->service->title : '-';
        });

        $dataTable->editColumn('doctor_id', function (Testimonial $testimonial) {
            return $testimonial->doctor ? $testimonial->doctor->name : '-';
        });

        $dataTable->editColumn('rating', function (Testimonial $testimonial) {
            return $testimonial->rating ? $testimonial->rating . ' / 5' : '-';
        });


        return $dataTable->addColumn('action', function (Testimonial $testimonial) {
            return view('admin.testimonials.datatables_actions', compact('testimonial'));
        })->filterColumn('title', function ($query, $keyword) {

            $query->whereTranslationLike('title', '%' . $keyword . '%');

        })->filterColumn('job', function ($query, $keyword) {

            $query->whereTranslationLike('job', '%' . $keyword . '%');

        })->rawColumns(["action", 'title','job', 'image', 'status', 'featured']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param testimonialDataTable $model
     * @return Builder
     */
    public function query(Testimonial $model)
    {
        return $model->newQuery()->with(['translations', 'service', 'doctor']);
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
            'title' => new Column(['title' => __('testimonials.fields.title'), 'data' => 'title']),
            'image' => new Column(['title' => __('testimonials.fields.image'), 'data' => 'image']),
            'job' => new Column(['title' => __('testimonials.fields.job'), 'data' => 'job']),
            'rating' => new Column(['title' => __('testimonials.fields.rating'), 'data' => 'rating']),
            'service_id' => new Column(['title' => __('testimonials.fields.service_id'), 'data' => 'service_id']),
            'doctor_id' => new Column(['title' => __('testimonials.fields.doctor_id'), 'data' => 'doctor_id']),
            'status' => new Column(['title' => __('testimonials.fields.status'), 'data' => 'status']),
            'featured' => new Column(['title' => __('testimonials.fields.featured'), 'data' => 'featured']),

        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'testimonials_datatable_' . time();
    }
}
