<?php

namespace App\Http\Requests\Admin\Licenses;

use App\Models\License;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateLicenseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = License::$rules;
        return RuleFactory::make(array_merge([], $rules));
    }
}
