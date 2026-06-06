<?php

namespace App\Http\Requests\Admin\Courses\Categories;

use App\Models\Color;
use App\Models\CourseCategory;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateCourseCategoryRequest extends FormRequest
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
        $rules = CourseCategory::$rules;
        $rules_final = RuleFactory::make(array_merge([
           // '%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
