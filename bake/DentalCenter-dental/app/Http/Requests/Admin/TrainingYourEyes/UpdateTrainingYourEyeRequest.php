<?php

namespace App\Http\Requests\Admin\TrainingYourEyes;

use App\Models\TrainingYourEye;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingYourEyeRequest extends FormRequest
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
      $rules=  TrainingYourEye::$rules;
        return $rules;
    }
}
