<?php

namespace App\Http\Controllers\API\EBook;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\LessonResource;
use App\Http\Resources\EBook\UnitResource;
use App\Models\EBook\Book;
use App\Models\EBook\Lesson;
use App\Models\EBook\Unit;
use Illuminate\Http\Request;


class LessonAPIController extends AppBaseController
{
    public function index(Request $request)
    {
        try {
            $unit_id = $request->input('unit_id');

            if (!Unit::find($unit_id))
                return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.unit')]));

            $lessons = Lesson::with(['unit.book.level', 'unit.book.school_class', 'unit.book.semester'])
                ->where('unit_id',$unit_id)
                ->orderby('sort', 'asc')
                ->paginate(env('BACKEND_PAGINATION'));
            $lessons_resources = LessonResource::collection($lessons)->response()->getData(true);



            return $this->sendResponse($this->formatDataAPI('lessons', $lessons_resources), trans('backend.api.retrieved'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $lesson = Lesson::with(['unit.book.level', 'unit.book.school_class', 'unit.book.semester'])->find($id);

            if (!$lesson)
                return $this->sendError(trans('backend.api.not_found'));

            $lesson_resources = new LessonResource($lesson);
            return $this->sendResponse(
                $lesson_resources,
                __('lang.api.retrieved', ['model' => __('lessons.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
