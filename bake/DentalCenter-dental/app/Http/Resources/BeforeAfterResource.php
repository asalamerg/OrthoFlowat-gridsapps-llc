<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Resources\Json\JsonResource;

class BeforeAfterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'case_notes' => $this->case_notes,
            'duration' => $this->duration,
            'image_before' => $this->image_before,
            'image_after' => $this->image_after,
            'patient_anonymous_label' => $this->patient_anonymous_label,
            'consent_status' => $this->consent_status,
            'sort_order' => $this->sort_order,
            'visibility' => $this->visibility,
            'status' => $this->status,
            'service' => new ServicesResource($this->whenLoaded('service')),
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
