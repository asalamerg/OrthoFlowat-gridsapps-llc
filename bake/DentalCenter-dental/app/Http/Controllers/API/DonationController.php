<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends AppBaseController
{
    public function getAllDonations()
    {
        try {
            $donations = Donation::paginate(10);
            $donations_resources = DonationResource::collection($donations)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('donations', $donations_resources),
                __('lang.api.retrieved', ['model' => __('donations.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getDonationDetails($id)
    {
        try {
            $donation = Donation::where('id', $id)->first();
            if (empty($donation)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('donations.singular')])
                );
            }

            return $this->sendResponse(
                new DonationResource($donation),
                __('lang.api.retrieved', ['model' => __('donations.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
