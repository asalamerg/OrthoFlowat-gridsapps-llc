<?php

namespace App\Http\Controllers\API\EBook\Student;

use App\Http\Controllers\AppBaseController;


use App\Models\EBook\BookReport;
use App\Models\EBook\PageSection;
use Illuminate\Http\Request;


class BookReportsAPIController extends AppBaseController
{
    public function __construct()
    {


        $this->middleware('auth:api-student');
    }

    public function index(Request $request)
    {
        $student_id = auth('api-student')->id();
        $book_reports = BookReport::with(['book', 'page', 'page_section', 'student'])
            ->where('student_id', $student_id)
            ->when(request('selected_book_id'), function ($q) {
                $q->where('book_id', request('selected_book_id'));
            })
            ->when(request('selected_from') && request('selected_to'), function ($q) {
                $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
            })
            ->orderby('id', request('sort', 'desc'))
            ->paginate(env('BACKEND_PAGINATION'));

        $charts = $this->charts($student_id, $request);
        $data['book_reports'] = $book_reports;
        $data['charts'] = $charts;

        return $this->sendResponse($data, trans('backend.api.saved'));
    }

    public function store(Request $request)
    {
        $page_section_id = $request->input('page_section_id');
        $page_section = PageSection::with(['page.lesson.unit.book.level'])->find($page_section_id);
        if (!$page_section)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.page_section')]));

        $request_data = $request->except(['book_id', 'page_id', 'student_id', 'type']);
        $request_data['student_id'] = auth('api-student')->id();
        $request_data['type'] = $page_section->type;
        $request_data['page_id'] = $page_section->page->id;
        $request_data['book_id'] = $page_section->page->lesson->unit->book->id;
        $book_report = BookReport::create($request_data);

        return $this->sendResponse($book_report, trans('backend.api.saved'));
    }

    public function charts($student_id, Request $request)
    {
        $charts = [
            ['chart_key' => 'event_category', 'chart_name' => __('backend.event_category'), 'foreign' => false],
            ['chart_key' => 'event_action', 'chart_name' => __('backend.event_action'), 'foreign' => false],
            ['chart_key' => 'type', 'chart_name' => __('backend.type'), 'foreign' => false],
            ['chart_key' => 'book_id', 'chart_name' => __('backend.book'), 'foreign' => true, 'relation' => 'book', 'title' => 'title_en'],
            ['chart_key' => 'page_id', 'chart_name' => __('backend.page'), 'foreign' => true, 'relation' => 'page', 'title' => 'title'],
            ['chart_key' => 'page_section_id', 'chart_name' => __('backend.page_section'), 'foreign' => true, 'relation' => 'page_section', 'title' => 'title'],
            ['chart_key' => 'student_id', 'chart_name' => __('backend.student'), 'foreign' => true, 'relation' => 'student', 'title' => 'name'],
        ];

        $data = [];
        foreach ($charts as $chart) {
            if ($chart['foreign'])
                $cf_details_lines = BookReport::with(['book', 'page', 'page_section', 'student'])->select('id', 'book_id', 'page_id', 'student_id', 'page_section_id', \DB::raw('sum(total_time) as sum_total_time'), \DB::raw('CAST(count(*) AS UNSIGNED) as num'))
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();
            else
                $cf_details_lines = BookReport::select(\DB::raw('sum(total_time) as sum_total_time'), \DB::raw('CAST(count(*) AS UNSIGNED) as num'), "{$chart["chart_key"]} as label")
                    ->when(request('selected_book_id'), function ($q) {
                        $q->where('book_id', request('selected_book_id'));
                    })
                    ->when(request('selected_student_id'), function ($q) use ($student_id) {
                        $q->where('student_id', $student_id);
                    })
                    ->when(request('selected_from') && request('selected_to'), function ($q) {
                        $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
                    })
                    ->groupBy($chart['chart_key'])
                    ->withCasts(['num' => 'integer'])
                    ->get();

            $data[$chart['chart_key']] = $cf_details_lines;
        }

        return $data;
    }
}
