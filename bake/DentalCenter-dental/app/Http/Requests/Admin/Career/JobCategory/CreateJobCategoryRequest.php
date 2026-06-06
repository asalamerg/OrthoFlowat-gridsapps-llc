<?php

namespace App\Http\Requests\Admin\Career\JobCategory;

use App\Models\JobCategory;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateJobCategoryRequest extends FormRequest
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
        $rules = JobCategory::$rules;
        $rules_final = RuleFactory::make(array_merge([
           // '%name%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
