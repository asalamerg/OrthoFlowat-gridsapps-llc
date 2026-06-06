<?php

namespace App\Http\Requests\Admin\Career\Jobs;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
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
            'code' => 'required',
            'application_deadline' => 'required',
            'experience_in_years' => 'required',
            'salary' => 'required',
            'email' => 'required|email',
            'status' => 'required',
            'category_id' => 'required|exists:job_categories,id',
            'title' => 'required',
            'employment_status' => 'required',
            'job_responsibilities' => 'required',
            'educational_requirements' => 'required',
            'experience_requirements' => 'required',
            'job_location' => 'required',
            'read_before_apply' => 'required'
        ];
    }
}
