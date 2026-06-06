<?php

namespace App\Http\Requests\API\EBook;


use App\Helpers\APIRequest;
use App\Models\EBook\Student;

class RegisterStudentAPIRequest extends APIRequest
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


        $rules = Student::$rules;
        $rules['is_active']='';
//        $rules['email']='required|email|unique:students';
//        $rules['phone']='required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15|unique:students';
//        $rules['passport_no']='required|unique:students';
//        $rules['username']='required|unique:students';
//        $rules['school_class_id']='';
//        $rules['phone']='';

        return $rules;

    }


}
