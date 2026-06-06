<?php

namespace App\Http\Requests\Admin\EBook\BookPages;

use App\Models\EBook\BookPage;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateBookPageRequest extends FormRequest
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
        $rules = BookPage::$rules;
        $rules_final = RuleFactory::make(array_merge([
          //  '%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
