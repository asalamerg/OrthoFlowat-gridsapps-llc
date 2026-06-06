<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $images = null;
        if (!empty($this->images))
            $images = explode(',',$this->images);
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'summary' => $this->summary,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'current_price' => $this->current_price,
            'previous_price' => $this->previous_price,

            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
            'num_rates' => $this->numberOfRatings(),
            'num_reviews' => $this->numberOfReviews(),
            'avg_reviews' => $this->averageRating(2),
//            'comments_count' => $video->comments()->count(),
//            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'status' => $this->status,
            'category' => $this->category,
            'images' => $images,
        ];
    }
}
