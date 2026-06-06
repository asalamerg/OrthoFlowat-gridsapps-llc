<?php

namespace App\Http\Requests\Admin\EBook\Quizzes;

use App\Models\EBook\Quiz;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuizRequest extends FormRequest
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
      $rules=  Quiz::$rules;
        return $rules;
    }
}
