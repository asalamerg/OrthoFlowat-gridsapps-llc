<?php

namespace App\DataTables\Admin\EBook;

use App\Models\EBook\Answer;
use App\Models\EBook\Question;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class AnswerDataTable extends DataTable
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


        $dataTable->editColumn('is_correct', function (Answer $answer) {

            $value = $answer->is_correct;
            return view('includes.datatables_column_bool', compact('value'));
        });
        $dataTable->editColumn('answer_img', function (Answer $answer) {

            $photo = $answer->answer_img;
            return view('includes.lazy_photo', compact('photo'));
        });


        return $dataTable->addColumn('action', function (Answer $answer) {
            return view('admin.e-books.answers.datatables_actions', compact('answer'));
        })->rawColumns(["action", 'title', 'answer_img', 'is_correct']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param Answer $model
     * @return Builder
     */
    public function query(Answer $model)
    {
        $question_id = request('question_id');
        return $model->newQuery()->where('question_id', $question_id);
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
        $question_id = request('question_id');
        $question = Question::find($question_id);
        if ($question->question_type == Question::$QUESTION_TYPE_FILL_IN_THE_BLANK) {
            $columns = ['title', 'answer_two_gap_match', 'answer_order'];
        } elseif ($question->question_type == Question::$QUESTION_TYPE_IMAGE_ANSWERING || $question->question_type == Question::$QUESTION_TYPE_IMAGE_MATCHING || $question->question_type == Question::$QUESTION_TYPE_IMAGE_MATCHING_IMAGE) {
            $columns = ['title', 'answer_img', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_MATCHING || $question->question_type == Question::$QUESTION_TYPE_MATCHING_WITH_POSITION || $question->question_type == Question::$QUESTION_TYPE_RANDOM_IMAGE_WITH_POSITION) {
            $columns = ['title', 'answer_two_gap_match', 'answer_view_format', 'answer_img', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_MATCHING_WITH_TWO_TITLES || $question->question_type == Question::$QUESTION_TYPE_MATCHING_WITH_TABLE_DRAGGING) {
            $columns = ['title', 'answer_two_gap_match', 'answer_view_format', 'answer_img', 'match_type', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_MULTIPLE_CHOICE) {
            $columns = ['title', 'answer_view_format', 'answer_img', 'is_correct', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_ORDERING) {
            $columns = ['title', 'answer_view_format', 'answer_img', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_SINGLE_CHOICE || $question->question_type == Question::$QUESTION_TYPE_ODD_WORD) {
            $columns = ['title', 'answer_view_format', 'answer_img', 'is_correct', 'answer_order'];

        } elseif ($question->question_type == Question::$QUESTION_TYPE_TRUE_FALSE) {
            $columns = ['title', 'is_correct', 'answer_order'];

        } else {
            $columns = ['title', 'answer_two_gap_match', 'answer_view_format', 'answer_img', 'answer_order'];
        }
        $columns_array = [];
        $columns_array['id'] = new Column(['title' => '#', 'data' => 'id', 'visible' => true, 'printable' => false, 'searchable' => false, 'exporting' => false]);
        foreach ($columns as $column) {
            $columns_array[$column] = new Column(['title' => __("EBook/answers.fields.$column"), 'data' => "$column"]);
        }
        return $columns_array;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'answers_datatable_' . time();
    }
}
