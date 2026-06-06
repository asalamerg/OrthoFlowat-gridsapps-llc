<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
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
            'job' => $this->job,
            'image' => $this->image,
            'description' => $this->description,
            'rating' => $this->rating,
            'source' => $this->source,
            'video_url' => $this->video_url,
            'status' => $this->status,
            'featured' => (bool)$this->featured,
            'service' => new ServicesResource($this->whenLoaded('service')),
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'approved_at' => $this->approved_at ? $this->approved_at->toDateTimeString() : null,
        ];
    }
}
