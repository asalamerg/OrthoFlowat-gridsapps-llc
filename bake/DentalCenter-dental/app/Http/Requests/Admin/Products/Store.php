<?php

namespace App\Http\Requests\Admin\Products;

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
            'images' => 'required|array|min:1',
            'title' => 'required|string',
            'summary' => 'required|string',
            'description' => 'required|string',
            'current_price' => 'required',
            'previous_price' => 'required',
            'product_category_id' => 'required|exists:product_categories,id',
            'status' => 'required',
        ];
    }
}
