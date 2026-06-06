<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\SectionResource;
use App\Models\Section;


class SectionController extends AppBaseController
{


    public function getSectionDetails($type)
    {
        try {
            $section = Section::where('type', $type)->get();
            if ($section) {

                return $this->sendResponse(
                    SectionResource::collection($section),
                    __('lang.api.retrieved', ['model' => __('sections.plural')])
                );
            }
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('sections.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }


}
