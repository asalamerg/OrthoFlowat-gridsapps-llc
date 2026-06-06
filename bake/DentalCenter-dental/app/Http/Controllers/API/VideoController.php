<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\VideoResource;
use App\Models\Video;

class VideoController extends AppBaseController
{
    public function getAllVideos()
    {
        try {
            $videos = Video::where('is_active', 1)->paginate(10);
            $videos_resources = VideoResource::collection($videos)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('videos', $videos_resources),
                __('lang.api.retrieved', ['model' => __('videos.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getVideoDetails($id)
    {
        try {
            /** @var Video $video */
            $video = Video::where('is_active', 1)->find($id);

            if (empty($video)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('videos.singular')])
                );
            }
            return $this->sendResponse(
                new VideoResource($video),
                __('lang.api.retrieved', ['model' => __('videos.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
