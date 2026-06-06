<?php

namespace App\Http\Requests\Admin\Portfolios;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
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
        return [
            'image' => 'required',
            'title' => 'required|string',
            'client_name' => 'required|string',
            'status' => 'required|string',
            'text' => 'required',
            'services_id' => 'required|exists:services,id',
            'website_link' => 'nullable',
            'start_date' => 'date',
            'submission_date' => 'date'
        ];
    }
}
