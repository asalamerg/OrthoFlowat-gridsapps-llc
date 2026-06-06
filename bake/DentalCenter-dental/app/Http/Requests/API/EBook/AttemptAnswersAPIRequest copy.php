<?php

namespace App\Http\Requests\API\EBook;

use App\Helpers\APIRequest;
use App\Models\EBook\AttemptAnswer;

class AttemptAnswersAPIRequest extends APIRequest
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
        return [
            'answers'=>'required|array|min:1',
            'quiz_attempt_id' => 'required|exists:quiz_attempts,id',
            'answers.*.question_id'=>'required|exists:questions,id',
            'answers.*.given_answer'=>'required',
        ];
    }


}
