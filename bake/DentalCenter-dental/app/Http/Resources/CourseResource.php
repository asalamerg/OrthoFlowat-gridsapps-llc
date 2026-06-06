<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $images = null;
        if (!empty($this->image))
            $images = explode(',',$this->image);
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'overview' => $this->overview,
            'instructor_details' => $this->instructor_details,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'images' =>$images,
            'course_duration' => $this->course_duration,
            'current_price' => $this->current_price,
            'previous_price' => $this->previous_price,
            'course_video' => $this->course_video,
            'instructor_name' => $this->instructor_name,
            'instructor_occupation' => $this->instructor_occupation,
            'category' => $this->category,

            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
            'num_rates' => $this->numberOfRatings(),
            'num_reviews' => $this->numberOfReviews(),
            'avg_reviews' => $this->averageRating(2),
        ];
    }
}
