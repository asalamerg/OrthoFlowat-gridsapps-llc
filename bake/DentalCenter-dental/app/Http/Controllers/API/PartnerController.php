<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\PartnerResource;
use App\Models\Partner;


class PartnerController extends AppBaseController
{
    public function getAllPartners()
    {
        try {
            $partners = Partner::paginate(10);
            $partners_resources = PartnerResource::collection($partners)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('partners', $partners_resources),
                __('lang.api.retrieved', ['model' => __('partners.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getPartnerDetails($id)
    {
        try {
            /** @var  Partner $page */
            $page = Partner::find($id);

            if (empty($page)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('partners.singular')])
                );
            }
            return $this->sendResponse(
                new PartnerResource($page),
                __('lang.api.retrieved', ['model' => __('partners.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
