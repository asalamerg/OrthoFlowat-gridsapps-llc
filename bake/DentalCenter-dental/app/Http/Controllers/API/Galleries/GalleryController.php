<?php

namespace App\Http\Controllers\API\Galleries;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;

class GalleryController extends AppBaseController
{
    public function getGalleries(){
        try{
            $galleries = Gallery::with('category')->paginate(10);
            $galleries_resources = GalleryResource::collection($galleries)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('galleries', $galleries_resources),
                __('lang.api.retrieved', ['model' => __('galleries.plural')])
            );
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());

        }
    }

    public function getGalleryDetails($id){


        $gallery = Gallery::find($id);

        if (empty($gallery)) {
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('galleries.singular')])
            );
        }
        return $this->sendResponse(
            new GalleryResource($gallery),
            __('lang.api.retrieved', ['model' => __('galleries.singular')])
        );
    }
}
