<?php

namespace App\Http\Resources\LearningEnglish;

use App\Models\EBook\Student;
use App\Models\SpeakLanguage;
use Illuminate\Http\Resources\Json\JsonResource;

class SpeakLanguageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $isIndex = $request->routeIs('learing-english.lessons-contents.index');


        $user = Student::find(auth('api-student')->id());
        $speakLanguage = SpeakLanguage::find($this->id);
        $is_favorite = $user ? $user->hasFavorited($speakLanguage) : false;

        $data = parent::toArray($request);
        $data['is_favorite'] = $is_favorite;
     
        if ($this->relationLoaded('main_lesson')) {
            $data['main_lesson'] = $isIndex
                ? [
                    'id' => $this->main_lesson->id,
                    'title' => $this->main_lesson->title,
                ]
                : $this->main_lesson;
        } else {
            $data['main_lesson'] = [
                'id' => optional($this->main_lesson)->id,
                'title' => optional($this->main_lesson)->title,
            ];
        }


        return $data;

    }
}
