<?php

namespace App\Http\Requests\Admin\SupportTickets;

use App\Models\SupportTicket;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSupportTicketRequest extends FormRequest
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
        $rules = SupportTicket::$rules;
        return $rules;
    }
}
