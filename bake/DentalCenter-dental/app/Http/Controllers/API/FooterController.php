<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Models\Footer;
use App\Models\UserfulLink;
use Illuminate\Http\Request;

class FooterController extends AppBaseController
{
    public function getAllLinks()
    {
        try {
            $links = UserfulLink::paginate(10);
            return $this->sendResponse(
                $links,
                __('lang.api.retrieved', ['model' => __('links.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getLinkDetails($id)
    {
        try {
            $link = UserfulLink::where('id', $id)->first();
            if (empty($link)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('links.singular')])
                );
            }

            return $this->sendResponse(
                $link,
                __('lang.api.retrieved', ['model' => __('links.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getFooterData($id)
    {
        try {
            $footer_data = Footer::where('id', $id)->first();
            if ($footer_data) {
                return $this->sendResponse(
                    $footer_data,
                    __('lang.api.retrieved', ['model' => __('links.singular')])
                );
            }
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('links.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
