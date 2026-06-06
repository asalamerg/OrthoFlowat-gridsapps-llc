<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobCategoryResource extends JsonResource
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
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'code' => $this->code,
            'icon' => $this->icon,
            'jobs' =>  JobResource::collection($this->whenLoaded('jobs')),
            'jobs_count' => $this->when(
                isset($this->jobs_count),
                $this->jobs_count
            ),
            'status' => $this->status,
        ];
    }
}
