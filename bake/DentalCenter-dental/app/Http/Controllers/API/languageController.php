<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\LangResource;
use App\Models\Language;
use Illuminate\Http\Request;

class languageController extends AppBaseController
{
    public function getLanguages()
    {
        try {
            $langs = Language::paginate(10);
            $langs_resources = LangResource::collection($langs)->response()->getData(true);
            return $this->sendResponse(
                $this->formatDataAPI('lang', $langs_resources),
                __('lang.api.retrieved', ['model' => __('lang.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getLanguageDetails($id)
    {
        try {
            $lang = Language::find($id);

            if (empty($lang)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('lang.singular')])
                );
            }
            return $this->sendResponse(
                new LangResource($lang),
                __('lang.api.retrieved', ['model' => __('lang.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
