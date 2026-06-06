<?php

namespace App\Http\Requests\Admin\Courses;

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
            'id' => 'required|exists:courses,id',
            'image' => 'image',
            'course_category_id' => 'required|exists:course_categories,id',
            'course_duration' => 'required',
            'current_price' => 'required',
            'previous_price' => 'required',
            'course_video' => 'required',
            'instructor_name' => 'required|string',
            'instructor_occupation' => 'required',
            'title' => 'required|string',
            'summary' => 'required|string',
            'overview' => 'required|string',
            'instructor_details' => 'required|string',
        ];
    }
}
