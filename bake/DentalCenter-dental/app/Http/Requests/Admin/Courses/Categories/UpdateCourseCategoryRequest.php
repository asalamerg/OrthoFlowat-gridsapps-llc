<?php

namespace App\Http\Requests\Admin\Courses\Categories;

use App\Models\CourseCategory;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseCategoryRequest extends FormRequest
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
      $rules=  CourseCategory::$rules;
        return $rules;
    }
}
