<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\LearningEnglish\PodCastResource;
use App\Models\PodCast;


class PodCastAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $PodCasts = PodCast::with([ 'students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')
            ->paginate(10);
            $PodCasts_resources = PodCastResource::collection($PodCasts)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('podcasts', $PodCasts_resources),
                __('lang.api.retrieved', ['model' => __('podcasts.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  PodCast $PodCast */
            $PodCast = PodCast::with([ 'students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')->find($id);

            if (empty($PodCast)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('podcasts.singular')])
                );
            }
            return $this->sendResponse(
                new PodCastResource($PodCast),
                __('lang.api.retrieved', ['model' => __('podcasts.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function enrollPodcast($id)
    {
        try {
            /** @var  Podcast $podcast */
            $podcast = Podcast::find($id);

            if (empty($podcast)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('podcasts.singular')])
                );
            }

            if (auth('api-student')->check()) {
                $podcast->students()->syncWithoutDetaching([auth('api-student')->id()]);
            }

            return $this->sendResponse(
                [
                    'podcast' => new PodcastResource($podcast),
                ],
                __('lang.api.retrieved', ['model' => __('podcasts.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
