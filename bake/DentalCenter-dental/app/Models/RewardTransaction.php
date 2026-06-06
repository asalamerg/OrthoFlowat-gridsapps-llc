<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'points' => 'integer',
        'balance_after' => 'integer',
    ];

    public static $rules = [
        'patient_id' => 'required|exists:patients,id',
        'reward_point_id' => 'nullable|exists:reward_points,id',
        'points' => 'required|integer',
        'type' => 'required|in:earn,redeem,adjustment',
        'notes' => 'nullable|string',
    ];

    /**
     * Get the patient that owns the transaction
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the reward point rule used (if any)
     */
    public function rewardPoint()
    {
        return $this->belongsTo(RewardPoint::class);
    }

    /**
     * Get the admin who created this transaction
     */
    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * Get the reference model (polymorphic)
     */
    public function reference()
    {
        return $this->morphTo();
    }

    /**
     * Scope for earn transactions
     */
    public function scopeEarnings($query)
    {
        return $query->where('type', 'earn');
    }

    /**
     * Scope for redeem transactions
     */
    public function scopeRedemptions($query)
    {
        return $query->where('type', 'redeem');
    }

    public function scopeSelection($q)
    {
        return $q->select(['id', 'patient_id', 'reward_point_id', 'points', 'balance_after', 'type', 'notes', 'created_by', 'created_at']);
    }
}
