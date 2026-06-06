<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'breadcrumb_title' => $this->breadcrumb_title,
            'breadcrumb_subtitle' => $this->breadcrumb_subtitle,
            'status' => $this->status,
            'code' => $this->code,
            'related_sections' => $this->related_sections,
        ];
    }
}
