<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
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
            'text' => $this->text,
            'client_name' => $this->client_name,
            'meta_keywords' => $this->meta_keywords,
            'meta_description' => $this->meta_description,
            'image' =>  $this->image,
            'code' => $this->code,
            'status' => $this->status,
            'start_date' => $this->start_date,
            'submission_date' => $this->submission_date,
            'website_link' => $this->website_link,
            'services' => $this->services,
        ];
    }
}
