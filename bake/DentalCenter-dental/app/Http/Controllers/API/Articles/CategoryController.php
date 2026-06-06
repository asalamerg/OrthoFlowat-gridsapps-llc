<?php

namespace App\Http\Controllers\API\Articles;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleCategoryResource;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;

class CategoryController extends AppBaseController
{
    public function getAllArticleCategories()
    {
        try {
            $categories = ArticleCategory::paginate(10);

            $categories_resources = ArticleCategoryResource::collection($categories)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('categories', $categories_resources),
                __('lang.api.retrieved', ['model' => __('categories.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getArticleCategoryDetails($id)
    {
        try {
            $category = ArticleCategory::with('articles')->find($id);

            if (empty($category)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('categories.singular')])
                );
            }
            return $this->sendResponse(
                new ArticleCategoryResource($category),
                __('lang.api.retrieved', ['model' => __('categories.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
