<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingCampaign extends Model
{
    use HasFactory;

    public $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'opens' => 'integer',
        'clicks' => 'integer',
        'conversions' => 'integer',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    public static $rules = [
        'name' => 'required|string|max:150',
        'channel' => 'required|in:email,sms,whatsapp,ads',
        'target_segment' => 'nullable|string|max:150',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'status' => 'required|in:draft,active,completed',
        'opens' => 'nullable|integer|min:0',
        'clicks' => 'nullable|integer|min:0',
        'conversions' => 'nullable|integer|min:0',
        'created_by' => 'required|exists:employees,id',
    ];

    public function creator()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }
}
