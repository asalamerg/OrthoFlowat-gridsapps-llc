<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends AppBaseController
{
    public function store(Request $request)
    {
        try {
            $request_data = $request->except('_token');


            // Store Data
            $contact = Contact::create($request_data);
            return $this->sendResponse(
                $contact,
                __('lang.api.retrieved', ['model' => __('contacts.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }


}
