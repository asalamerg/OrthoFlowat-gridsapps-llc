<?php

namespace App\Http\Requests\Admin\Invoices;

use App\Models\Invoice;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Invoice::$rules;
        return RuleFactory::make(array_merge([], $rules));
    }
}
