<?php

namespace App\Http\Requests\Admin\AudioBooks;

use App\Models\AudioBook;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateAudioBookRequest extends FormRequest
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
        $rules = AudioBook::$rules;
        $rules_final = RuleFactory::make(array_merge([
            //'%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
