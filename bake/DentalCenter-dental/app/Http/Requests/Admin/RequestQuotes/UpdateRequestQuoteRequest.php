<?php

namespace App\Http\Requests\Admin\RequestQuotes;

use App\Models\RequestQuote;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestQuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
      $rules=  RequestQuote::$rules;
        return $rules;
    }
}
