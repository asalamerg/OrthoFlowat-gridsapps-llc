<?php

namespace App\Http\Requests\Admin\EBook\SchoolPrivacies;

use App\Models\EBook\SchoolPrivacy;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolPrivacyRequest extends FormRequest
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
      $rules=  SchoolPrivacy::$rules;
        return $rules;
    }
}
