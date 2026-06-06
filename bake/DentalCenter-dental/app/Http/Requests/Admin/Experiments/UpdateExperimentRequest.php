<?php

namespace App\Http\Requests\Admin\Experiments;

use App\Models\Experiment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateExperimentRequest extends FormRequest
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
      $rules=  Experiment::$rules;
        return $rules;
    }
}
