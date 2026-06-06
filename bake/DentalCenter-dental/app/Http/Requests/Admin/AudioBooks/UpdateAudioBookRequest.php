<?php

namespace App\Http\Requests\Admin\AudioBooks;

use App\Models\AudioBook;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAudioBookRequest extends FormRequest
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
      $rules=  AudioBook::$rules;
        return $rules;
    }
}
