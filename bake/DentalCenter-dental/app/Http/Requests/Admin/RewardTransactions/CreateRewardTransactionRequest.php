<?php

namespace App\Http\Requests\Admin\RewardTransactions;

use Illuminate\Foundation\Http\FormRequest;

class CreateRewardTransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'reward_point_id' => 'nullable|exists:reward_points,id',
            'points' => 'required|integer|not_in:0',
            'type' => 'required|in:earn,redeem,adjustment',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
