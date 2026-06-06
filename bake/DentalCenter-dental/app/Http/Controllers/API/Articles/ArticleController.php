<?php

namespace App\Http\Controllers\API\Articles;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends AppBaseController
{
    public function getArticles()
    {
        try {
            $articles = Article::with('category')->paginate(10);
            $articles_resources = ArticleResource::collection($articles)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('fags', $articles_resources),
                __('lang.api.retrieved', ['model' => __('articles.plural')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getArticleDetails($id)
    {
        try {
            $article = Article::find($id);

            if (empty($article)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('articles.singular')])
                );
            }
            return $this->sendResponse(
                new ArticleResource($article),
                __('lang.api.retrieved', ['model' => __('articles.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
