<?php

namespace App\Http\Requests\Admin\RewardPoints;

use Illuminate\Foundation\Http\FormRequest;

class CreateRewardPointRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'points' => 'required|integer',
            'type' => 'required|in:earn,redeem,adjustment',
            'is_active' => 'boolean',
        ];
    }
}
