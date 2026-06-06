<?php

namespace App\Http\Requests\Admin\Courses\Bookings;

use App\Models\CourseBooking;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseBookingRequest extends FormRequest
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
      $rules=  CourseBooking::$rules;
        return $rules;
    }
}
