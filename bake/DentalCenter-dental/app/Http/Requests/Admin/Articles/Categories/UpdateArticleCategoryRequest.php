<?php

namespace App\Http\Requests\Admin\Articles\Categories;

use App\Models\ArticleCategory;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleCategoryRequest extends FormRequest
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
      $rules=  ArticleCategory::$rules;
        return $rules;
    }
}
