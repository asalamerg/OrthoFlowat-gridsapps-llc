<?php

namespace App\Http\Requests\API\EBook;

use App\Helpers\APIRequest;
use App\Models\EBook\Assignment;
use App\Models\EBook\Quiz;
use Astrotomic\Translatable\Validation\RuleFactory;

class CreateAssignmentAPIRequest extends APIRequest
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
        $rules = Assignment::$rules;
        $rules_final = RuleFactory::make(array_merge([
            //  '%title%' => 'required|string',
        ], $rules));

        return $rules_final;
    }


}
