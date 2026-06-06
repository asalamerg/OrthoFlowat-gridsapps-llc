<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicesResource extends JsonResource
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
            'icon' => $this->icon,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'image' => $this->image,
            'gallery' => $this->gallery ? explode(',', $this->gallery) : [],
            'features' => $this->features ? explode(',', $this->features) : [],
            'isFeatured' => $this->isFeatured,
            'status' => $this->status,
            'code' => $this->code,
            'faq' => $this->faq,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'tags' => $this->whenLoaded('tags', TagResource::collection($this->tags)),

        ];
    }
}
