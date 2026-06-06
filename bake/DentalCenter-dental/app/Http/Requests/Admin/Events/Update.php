<?php

namespace App\Http\Requests\Admin\Events;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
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
        return [
            'id' => 'required|exists:events,id',
            'image' => 'image',
            'event_category_id' => 'required|exists:event_categories,id',
            'date' => 'required|date',
            'time' => 'required',
            'ticket_cost' => 'required',
            'available_ticket_num' => 'required',
            'organizer_email' => 'required|email',
            'organizer_phone' => 'required',
            'organizer_website' => 'required',
            'venue_phone' => 'required',
            'title' => 'required|string',
            'content' => 'required|string',
            'organizer' => 'required',
            'venue' => 'required',
            'venue_location' => 'required',
        ];
    }
}
