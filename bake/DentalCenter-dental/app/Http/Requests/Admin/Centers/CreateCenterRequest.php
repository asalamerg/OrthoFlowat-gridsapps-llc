<?php

namespace App\Http\Requests\Admin\Centers;

use App\Models\Center;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateCenterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Center::$rules;
        return RuleFactory::make(array_merge([
            // '%name%' => 'required|string|max:255',
        ], $rules));
    }
}
