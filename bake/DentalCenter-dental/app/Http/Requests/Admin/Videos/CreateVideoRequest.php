<?php

namespace App\Http\Requests\Admin\Videos;

use App\Models\Video;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateVideoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Video::$rules;
        return RuleFactory::make($rules);
    }
}
