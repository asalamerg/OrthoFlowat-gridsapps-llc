<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'image' =>  $this->image,
            'isFeatured' => $this->isFeatured,
            'status' => $this->status,
            'blogs' => BlogResource::collection($this->whenLoaded('blogs')),
            'code' => $this->code,
            'name' => $this->name,
        ];
    }
}
