<?php

namespace App\Http\Requests\Admin\Centers;

use App\Models\Center;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCenterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return Center::$rules;
    }
}
