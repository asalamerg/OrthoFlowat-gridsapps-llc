<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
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
            'employment_status' => $this->employment_status,
            'job_responsibilities' => $this->job_responsibilities,
            'educational_requirements' => $this->educational_requirements,
            'experience_requirements' => $this->experience_requirements,
            'skills' => $this->skills,
            'description' => $this->description,
            'photo' => $this->photo,
            'job_location' => $this->job_location,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'read_before_apply' => $this->read_before_apply,
            'code' => $this->code,
            'application_deadline' => $this->application_deadline,
            'experience_in_years' => $this->experience_in_years,
            'salary' => $this->salary,
            'email' => $this->email,
            'status' => $this->status,
            'category' => new JobCategoryResource($this->whenLoaded('category')),

        ];
    }
}
