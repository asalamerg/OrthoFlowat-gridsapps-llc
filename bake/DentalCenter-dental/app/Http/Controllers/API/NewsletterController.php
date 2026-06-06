<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\API\NewsletterRequest;
use Newsletter;

class NewsletterController extends AppBaseController
{
    public function store(NewsletterRequest $request)
    {
        try {

            config(['newsletter.apiKey' => setting('MAILCHIMP_APIKEY')]);
            config(['newsletter.lists.subscribers.id' => setting('MAILCHIMP_LIST_ID')]);
            // Store Data
            $Newsletter = Newsletter::subscribe($request->email);

            return $this->sendResponse(
                $Newsletter,
                __('lang.api.retrieved', ['model' => __('newsletters.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }


}
