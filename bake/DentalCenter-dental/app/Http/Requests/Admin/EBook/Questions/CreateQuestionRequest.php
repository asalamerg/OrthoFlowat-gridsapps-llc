<?php

namespace App\Http\Requests\Admin\EBook\Questions;

use App\Models\EBook\Question;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateQuestionRequest extends FormRequest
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
        $rules = Question::$rules;
//        if(request('question_type')==Question::$QUESTION_TYPE_MATCHING_WITH_POSITION)
//            $rules['question_img']='required';
        $rules_final = RuleFactory::make(array_merge([
          //  '%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }
}
