<?php

namespace App\Http\Resources\LearningEnglish;

use Illuminate\Http\Resources\Json\JsonResource;

class AudioBookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = parent::toArray($request);
        $data['audio_list'] = json_decode($data['audio_list'], true);

        $translations = collect($data['translations'])->map(function ($item) {
            unset($item['audio_list']);
            return $item;
        })->all();

        $data['translations'] = $translations;

        return $data;

    }
}
