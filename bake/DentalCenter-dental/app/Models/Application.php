<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
    protected $guarded = [];
    public static $rules = [
        'user_id' => 'nullable|exists:users,id',
        'center_id' => 'nullable|exists:centers,id',
        'type' => 'required|in:new,renewal',
        'status' => 'required|in:draft,precheck,intake,review,inspection,payment_pending,approved,rejected,licensed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function deptReviews()
    {
        return $this->hasMany(DeptReview::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function license()
    {
        return $this->hasOne(License::class);
    }

    public function notifications()
    {
        return $this->hasMany(NotificationLog::class);
    }
}
