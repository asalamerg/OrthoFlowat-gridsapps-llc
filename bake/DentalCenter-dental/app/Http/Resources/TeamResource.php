<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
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
            'name' => $this->name,
            'job' => $this->job,
            'image' => $this->image,
            'phone' => $this->phone,
            'email' => $this->email,
            'description' => $this->description,
            'bio' => $this->bio,
            'years_of_experience' => $this->years_of_experience,
            'experience' => $this->experience,
            'address' => $this->address,
            'social_media_list' => $this->social_media_list,
            'educations' => $this->educations,
            'honors_awards' => $this->honors_awards,
            'skills' => $this->skills,
            'specialties' => $this->specialties,
            'opening_times' => $this->opening_times,
        ];
    }
}
