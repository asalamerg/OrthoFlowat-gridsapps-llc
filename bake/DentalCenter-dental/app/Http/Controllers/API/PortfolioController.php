<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\PortfolioResource;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends AppBaseController
{
    public function getAllPortfolios()
    {
        try {
            $portfolios = Portfolio::with('services')->paginate(10);
            $portfolios_resources = PortfolioResource::collection($portfolios)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('portfolios', $portfolios_resources),
                __('lang.api.retrieved', ['model' => __('portfolios.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getPortfolioDetails($id)
    {
        try {
            $portfolio = Portfolio::find($id);

            if (empty($portfolio)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('portfolios.singular')])
                );
            }
            return $this->sendResponse(
                new PortfolioResource($portfolio),
                __('lang.api.retrieved', ['model' => __('services.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
