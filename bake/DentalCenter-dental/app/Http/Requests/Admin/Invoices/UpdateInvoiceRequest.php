<?php

namespace App\Http\Requests\Admin\Invoices;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return Invoice::$rules;
    }
}
