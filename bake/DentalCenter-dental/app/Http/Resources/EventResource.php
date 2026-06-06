<?php

namespace App\Http\Resources;

use App\Models\EventCategory;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'organizer' => $this->organizer,
            'venue' => $this->venue,
            'venue_location' => $this->venue_location,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'image' =>  $this->image,
            'date' => $this->date,
            'time' => $this->time,
            'ticket_cost' => $this->ticket_cost,
            'available_ticket_num' => $this->available_ticket_num,
            'organizer_email' => $this->organizer_email,
            'organizer_phone' => $this->organizer_phone,
            'organizer_website' => $this->organizer_website,
            'venue_phone' => $this->venue_phone,
            'category' => new EventCategoryResource($this->whenLoaded('category'))
        ];
    }
}
