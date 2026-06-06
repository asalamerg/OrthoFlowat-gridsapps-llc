<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\Admin\RequestQuotes\CreateRequestQuoteRequest;
use App\Models\RequestQuote;

class RequestQuoteController extends AppBaseController
{
    public function store(CreateRequestQuoteRequest $request)
    {
        try {
            $request_data = $request->except('_token');


            // Store Data
            $request_quote = RequestQuote::create($request_data);
            return $this->sendResponse(
                $request_quote,
                __('lang.api.retrieved', ['model' => __('request_quotes.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }


}
