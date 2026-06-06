<?php

namespace App\Http\Requests\Admin\Licenses;

use App\Models\License;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLicenseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return License::$rules;
    }
}
