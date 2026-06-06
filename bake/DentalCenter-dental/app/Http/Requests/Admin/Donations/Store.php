<?php

namespace App\Http\Requests\Admin\Donations;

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
            'title' => 'required|string',
            'image' => 'required',
            'content' => 'required|string',
            'goal_amount' => 'required',
            'minimum_amount' => 'required',
            'custom_amount' => 'required',
        ];
    }
}
