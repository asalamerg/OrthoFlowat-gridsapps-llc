<?php

namespace App\Http\Requests\Admin\Payments;

use App\Models\Payment;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Payment::$rules;
        return RuleFactory::make(array_merge([], $rules));
    }
}
