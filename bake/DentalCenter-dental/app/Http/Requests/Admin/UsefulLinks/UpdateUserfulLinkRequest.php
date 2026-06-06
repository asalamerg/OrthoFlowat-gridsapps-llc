<?php

namespace App\Http\Requests\Admin\UsefulLinks;

use App\Models\Article;
use App\Models\UserfulLink;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserfulLinkRequest extends FormRequest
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
      $rules=  UserfulLink::$rules;
        return $rules;
    }
}
