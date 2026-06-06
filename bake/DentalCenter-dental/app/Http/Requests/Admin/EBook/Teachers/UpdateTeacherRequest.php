<?php

namespace App\Http\Requests\Admin\EBook\Teachers;

use App\Models\EBook\Teacher;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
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
      $rules=  Teacher::$rules;
      $rules['password']=  '';
        $rules['email'] = $rules['email'] . ",email," . $this->route("teacher");
        $rules['mobile'] = $rules['mobile'] . ",mobile," . $this->route("teacher");

        return $rules;
    }
}
