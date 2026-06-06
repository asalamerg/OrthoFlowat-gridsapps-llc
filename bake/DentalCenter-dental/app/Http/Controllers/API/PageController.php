<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Models\Page;

use RealRashid\SweetAlert\Facades\Alert;

class PageController extends AppBaseController
{
    public function getAllPages()
    {
        try {
            $pages = Page::paginate(10);
            $pages_resources = PageResource::collection($pages)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('pages', $pages_resources),
                __('lang.api.retrieved', ['model' => __('pages.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getPageDetails($id)
    {
        try {
            /** @var  Page $page */
            $page = Page::find($id);

            if (empty($page)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('pages.singular')])
                );
            }
            return $this->sendResponse(
                new PageResource($page),
                __('lang.api.retrieved', ['model' => __('pages.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
