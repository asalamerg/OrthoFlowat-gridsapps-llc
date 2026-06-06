<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultant extends Model
{
    use HasFactory;


    protected $table = 'consultants';
    public $guarded = [];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'status' => 'boolean',
    ];
    public static $rules = [
        'name' => 'required|string',
        'email' => 'required',
        'phone' => 'required',
        'status' => 'required',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function schedules()
    {
        return $this->morphMany(Schedule::class, 'scheduleable');
    }


    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }

    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }



}
