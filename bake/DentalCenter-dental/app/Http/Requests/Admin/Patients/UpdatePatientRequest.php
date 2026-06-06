<?php

namespace App\Http\Requests\Admin\Patients;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = \App\Models\Patient::$rules;
        $rules['email'] = 'nullable|email|max:255|unique:patients,email,' . $this->route('patient');
        return $rules;
    }
}
