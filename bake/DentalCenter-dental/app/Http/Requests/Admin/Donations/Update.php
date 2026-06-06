<?php

namespace App\Http\Requests\Admin\Donations;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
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
            'id' => 'required|exists:donations,id',
            'title' => 'required|string',
            'image' => 'image',
            'content' => 'required|string',
            'goal_amount' => 'required',
            'minimum_amount' => 'required',
            'custom_amount' => 'required',
        ];
    }
}
