<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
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
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'images' =>$this->image? explode(',', $this->image):[],
            'code' => $this->code,
            'category' => new GalleryCategoryResource($this->whenLoaded('category'))
        ];
    }
}
