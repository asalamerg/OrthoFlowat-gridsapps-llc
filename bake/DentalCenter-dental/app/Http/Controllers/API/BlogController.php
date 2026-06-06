<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\BlogResource;
use App\Models\Blog;

class BlogController extends AppBaseController
{
    public function getAllBlogs()
    {
        try {
            $latest = request('latest');
            $blogs = Blog::with('category');
            if ($latest)
                $blogs = $blogs->latest();

            $blogs = $blogs->paginate(10);


            $blogs_resources = BlogResource::collection($blogs)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('blogs', $blogs_resources),
                __('lang.api.retrieved', ['model' => __('blogs.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getBlogDetails($id)
    {
        try {
            $blog = Blog::with(['tags', 'category'])->find($id);

            if (empty($blog)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('blogs.singular')])
                );
            }

            // start increase view
            visits($blog)->increment(1);
            $blog->views = visits($blog)->count();
            $blog->save();
            // end increase view

            return $this->sendResponse(
                new BlogResource($blog),
                __('lang.api.retrieved', ['model' => __('blogs.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
