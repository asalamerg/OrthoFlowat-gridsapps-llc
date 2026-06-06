<?php

namespace App\Http\Requests\Admin\EBook\QuestionCategories;

use App\Models\EBook\QuestionCategory;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionCategoryRequest extends FormRequest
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
        $rules = QuestionCategory::$rules;
        return $rules;
    }
}
