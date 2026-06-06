<?php

namespace App\Http\Requests\Admin\Services;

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
            'id' => 'required|exists:services,id',
            'title' => 'required|string',
            'image' => 'image',
            'isFeatured' => 'required',
            'status' => 'required',
            'code' => 'required',
            'category_id' => 'required|exists:categories,id'
        ];
    }
}
