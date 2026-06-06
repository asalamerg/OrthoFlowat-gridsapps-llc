<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\LearningEnglish\AudioBookResource;
use App\Models\AudioBook;


class AudioBookAPIController extends AppBaseController
{
    public function index()
    {
        try {
            $AudioBooks = AudioBook::with([ 'students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')->paginate(10);
            $AudioBooks_resources = AudioBookResource::collection($AudioBooks)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('audio-books', $AudioBooks_resources),
                __('lang.api.retrieved', ['model' => __('audio-books.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function show($id)
    {
        try {
            /** @var  AudioBook $AudioBook */
            $AudioBook = AudioBook::with([ 'students' => function ($query) {
                $query->select('students.id', 'students.name', 'students.photo_file');
            }])->withCount('students')->find($id);

            if (empty($AudioBook)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('audio-books.singular')])
                );
            }
            return $this->sendResponse(
                new AudioBookResource($AudioBook),
                __('lang.api.retrieved', ['model' => __('audio-books.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function enrollAudiobook($id)
    {
        try {
            /** @var  Audiobook $audiobook */
            $audiobook = Audiobook::find($id);

            if (empty($audiobook)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('audiobooks.singular')])
                );
            }

            if (auth('api-student')->check()) {
                $audiobook->students()->syncWithoutDetaching([auth('api-student')->id()]);
            }

            return $this->sendResponse(
                [
                    'audiobook' => new AudiobookResource($audiobook),
                ],
                __('lang.api.retrieved', ['model' => __('audiobooks.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
