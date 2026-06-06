<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SurveyQuestionResource extends JsonResource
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
            'type' => $this->type,
            'label' => $this->label,
            'description' => $this->description,
            'placeholder' => $this->placeholder,
            'default_value' => $this->default_value,
            'is_required' => $this->is_required,
            'order' => $this->order,
            'settings' => $this->settings,
            'conditional_logic' => $this->conditional_logic,
            'options' => $this->options->map(fn($o) => [
                'id' => $o->id,
                'label' => $o->label,
                'value' => $o->value,
            ]),
        ];
    }
}
