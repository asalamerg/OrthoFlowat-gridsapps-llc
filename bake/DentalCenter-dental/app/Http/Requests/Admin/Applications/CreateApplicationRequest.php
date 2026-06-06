<?php

namespace App\Http\Requests\Admin\Applications;

use App\Models\Application;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateApplicationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Application::$rules;
        return RuleFactory::make(array_merge([
            // '%title%' => 'required|string|max:255',
        ], $rules));
    }
}
