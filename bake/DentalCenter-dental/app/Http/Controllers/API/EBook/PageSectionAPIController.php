<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\PageSectionResource;
use App\Models\EBook\Lesson;
use App\Models\EBook\PageSection;
use App\Models\EBook\BookPage as Page;

use Illuminate\Http\Request;


class PageSectionAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $page_id = $request->input('page_id');

            if (!Page::find($page_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.page')]));

            $page_sections = PageSection::with(['quiz','page.lesson.unit.book.level', 'page.lesson.unit.book.school_class', 'page.lesson.unit.book.semester'])
                ->where('book_page_id',$page_id)
                ->orderby('sort', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $page_sections_resources = PageSectionResource::collection($page_sections)->response()->getData(true);



            return $this->sendResponse($this->formatDataAPI('page_sections', $page_sections_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $page_section = PageSection::with(['quiz','page.lesson.unit.book.level', 'page.lesson.unit.book.school_class', 'page.lesson.unit.book.semester'])->find($id);

            if (!$page_section)
                return $this->sendError(trans('backend.api.not_found'));

            $page_section_resources = new PageSectionResource($page_section);

            return $this->sendResponse(
                $page_section,
                __('lang.api.retrieved', ['model' => __('page_sections.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
