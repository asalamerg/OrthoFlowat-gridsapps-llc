<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardPoint extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'points' => 'integer',
        'is_active' => 'boolean',
    ];

    public static $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'points' => 'required|integer',
        'type' => 'required|in:earn,redeem,adjustment',
        'is_active' => 'boolean',
    ];

    /**
     * Get all transactions using this reward point rule
     */
    public function transactions()
    {
        return $this->hasMany(RewardTransaction::class);
    }

    /**
     * Scope for active reward points
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for earn type
     */
    public function scopeEarnType($query)
    {
        return $query->where('type', 'earn');
    }

    public function scopeSelection($q)
    {
        return $q->select(['id', 'name', 'points', 'type', 'is_active']);
    }
}
