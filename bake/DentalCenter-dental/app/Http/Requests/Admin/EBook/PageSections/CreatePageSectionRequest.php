<?php

namespace App\Http\Requests\Admin\EBook\PageSections;

use App\Models\EBook\Level;
use App\Models\EBook\PageSection;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreatePageSectionRequest extends FormRequest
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
        $rules = PageSection::$rules;
        $rules_final = RuleFactory::make(array_merge([
          //  '%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
