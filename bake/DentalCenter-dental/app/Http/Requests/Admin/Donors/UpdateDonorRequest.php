<?php

namespace App\Http\Requests\Admin\Donors;

use App\Models\Donor;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDonorRequest extends FormRequest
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
      $rules=  Donor::$rules;
        return $rules;
    }
}
