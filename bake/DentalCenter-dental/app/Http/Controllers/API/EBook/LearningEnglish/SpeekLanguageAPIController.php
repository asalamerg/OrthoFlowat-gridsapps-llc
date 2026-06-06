<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Models\PodCast;
use App\Models\AudioBook;
use App\Models\EBook\Student;
use App\Models\SpeakLanguage;
use App\Http\Controllers\AppBaseController;
use App\Http\Resources\LearningEnglish\PodCastResource;
use App\Http\Resources\LearningEnglish\AudioBookResource;
use App\Http\Resources\LearningEnglish\SpeakLanguageResource;


class SpeekLanguageAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $speekLanguages = SpeakLanguage::when(request('category_id'), function ($q) {
                return $q->where('main_lesson_id', request('category_id'));
            })->with(['main_lesson','students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')
                ->orderBy('order', 'asc')
                //->dd();
                ->paginate(request('limit', 10));
            $speekLanguages_resources = SpeakLanguageResource::collection($speekLanguages)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('lessons-contents', $speekLanguages_resources),
                __('lang.api.retrieved', ['model' => __('lessons-contents.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  SpeakLanguage $speekLanguage */
            $speekLanguage = SpeakLanguage::with(['main_lesson', 'students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')
                ->find($id);

            if (empty($speekLanguage)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('lessons.singular')])
                );
            }

            // Increment the views
            $speekLanguage->increment('views');


            // Get the next and previous lessons
            $nextLessons = $speekLanguage->nextLessons();
            $previousLessons = $speekLanguage->previousLessons();

            return $this->sendResponse(
                [
                    'speakLanguage' => new SpeakLanguageResource($speekLanguage),
                    'next_lessons' => SpeakLanguageResource::collection($nextLessons),
                    'previous_lessons' => SpeakLanguageResource::collection($previousLessons),
                ],
                __('lang.api.retrieved', ['model' => __('lessons.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getPopularLessons()
    {
        $lessons = SpeakLanguage::with(['students' => function ($query) {
            $query->select('students.id', 'students.name', 'students.photo_file');
        }])
            ->withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(request('limit', 10)) // جلب أعلى 10 دروس
            ->get();

        return $this->sendResponse(
            [
                'speakLanguages' => SpeakLanguageResource::collection($lessons),
            ],
            __('lang.api.retrieved', ['model' => __('lessons.singular')])
        );
    }

    public function enrollLesson($id)
    {

        try {
            /** @var  SpeakLanguage $speekLanguage */
            $speekLanguage = SpeakLanguage::with('main_lesson')->find($id);

            if (empty($speekLanguage)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('lessons.singular')])
                );
            }
            if (auth('api-student')->check())
                $speekLanguage->students()->syncWithoutDetaching([auth('api-student')->id()]);


            return $this->sendResponse(
                [
                    'speakLanguage' => new SpeakLanguageResource($speekLanguage),
                ],
                __('lang.api.retrieved', ['model' => __('lessons.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function makeFavorite($model, $id)
    {
        $modelClass = $this->resolveModelClass($model);
        $resourceClass = $this->resolveResourceClass($model);

        if (!$modelClass || !$resourceClass) {
            return $this->sendError(__('Invalid content type.'));
        }

        $item = $modelClass::find($id);

        if (!$item) {
            return $this->sendError(__('lang.api.not_found', ['model' => $model]));
        }

        $student = Student::find(auth('api-student')->id());
        $student->toggleFavorite($item);
        $message = $student->hasFavorited($item)
            ? 'Added to Favorite'
            : 'Deleted from Favorite';

        return $this->sendResponse(
            new $resourceClass($item->refresh()),
            $message
        );
    }


    public function getFavorites($model)
    {
        $modelClass = $this->resolveModelClass($model);
        $resourceClass = $this->resolveResourceClass($model);

        if (!$modelClass || !$resourceClass) {
            return $this->sendError(__('Invalid content type.'));
        }

        $favorites = auth('api-student')->user()
            ->getFavoriteItems($modelClass)
            ->paginate(10);

        if ($favorites->isEmpty()) {
            return $this->sendError(__('lang.api.not_found', ['model' => $model]));
        }

        return $this->sendResponse(
            $resourceClass::collection($favorites)->response()->getData(true),
            __('lang.api.retrieved', ['model' => $model])
        );
    }



    protected function resolveModelClass($model)
    {
        return [
            'lesson' => SpeakLanguage::class,
            'audiobook' => AudioBook::class,
            'podcast' => PodCast::class,
        ][$model] ?? null;
    }

    protected function resolveResourceClass($model)
    {
        return [
            'lesson' => SpeakLanguageResource::class,
            'audiobook' => AudioBookResource::class,
            'podcast' => PodCastResource::class,
        ][$model] ?? null;
    }
}
