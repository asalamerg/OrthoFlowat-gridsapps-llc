<?php

namespace App\Http\Controllers\API\Galleries;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryCategoryResource;
use App\Http\Resources\GalleryResource;
use App\Models\GallaryCategory;
use Illuminate\Http\Request;

class CategoryController extends AppBaseController
{
    public function getAllGalleryCategories()
    {
        try {
            $categories = GallaryCategory::paginate(10);
            $categories_resources = GalleryCategoryResource::collection($categories)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getGalleryCategoryDetails($id)
    {
        try {
            $category = GallaryCategory::with('galleries')->find($id);
            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new GalleryCategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
