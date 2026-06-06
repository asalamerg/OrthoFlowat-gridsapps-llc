<?php

namespace App\Http\Requests\Admin\Plans;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlanRequest extends FormRequest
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
            'name' => 'required|min:3',
            'short_description' => 'required|min:3',
            'price' => 'required|min:0',
            'invoice_period' => 'required|min:0',
            'invoice_interval' => 'required|in:hour,day,week,month',
            'sort_order' => 'required',
        ];
    }
}
