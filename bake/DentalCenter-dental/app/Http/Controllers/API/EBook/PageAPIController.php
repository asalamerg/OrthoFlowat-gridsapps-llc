<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\PageResource;
use App\Models\EBook\BookPage as Page;
use App\Models\EBook\Lesson;
use Illuminate\Http\Request;


class PageAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $lesson_id = $request->input('lesson_id');

            if (!Lesson::find($lesson_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.lesson')]));

            $pages = Page::with(['lesson.unit.book.level', 'lesson.unit.book.school_class', 'lesson.unit.book.semester'])
                ->where('lesson_id',$lesson_id)
                ->orderby('sort', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $pages_resources = PageResource::collection($pages)->response()->getData(true);


            return $this->sendResponse($this->formatDataAPI('pages', $pages_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $page = Page::with(['lesson.unit.book.level', 'lesson.unit.book.school_class', 'lesson.unit.book.semester'])->find($id);

            if (!$page)
                return $this->sendError(trans('backend.api.not_found'));

            $page_resources = new PageResource($page);

            return $this->sendResponse(
                $page_resources,
                __('lang.api.retrieved', ['model' => __('pages.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
