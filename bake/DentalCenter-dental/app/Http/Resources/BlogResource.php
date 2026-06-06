<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'order' => $this->order,
            'image' =>$this->image,
            'gallery' =>$this->gallery? explode(',', $this->gallery):[],
            'features' => $this->features?explode(',', $this->features):[],
            'views' => $this->views,
            'type' => "blog",
            'username' => "admin",
            'comments' => [],
            'publish_date' => $this->publish_date,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'tags' => $this->whenLoaded('tags', TagResource::collection($this->tags)),

        ];
    }
}
