<?php

namespace App\Http\Requests\Admin\EBook\PageSections;

use App\Models\EBook\PageSection;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePageSectionRequest extends FormRequest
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
      $rules=  PageSection::$rules;
        return $rules;
    }
}
