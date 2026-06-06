<?php

namespace App\Http\Requests\Admin\Volunteers;

use App\Models\Volunteer;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVolunteerRequest extends FormRequest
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
      $rules=  Volunteer::$rules;
        return $rules;
    }
}
