<?php

namespace App\Http\Requests\API;

use App\Helpers\APIRequest;
use Illuminate\Foundation\Http\FormRequest;

class BookingCourse extends APIRequest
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
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'payment_method' => 'required|string',
            'payment_status' => 'required|string'
        ];
    }
}
