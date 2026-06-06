<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Charity extends Model
{
    use HasFactory;
    public $guarded = [];
    protected $with = [];
    protected $table = 'charities';
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'status' => 'boolean',
    ];

    public static $rules = [
        'title' => 'required|string',

        'status' => 'required',
    ];


    // get categories where status == true
    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }



    public function getStatus()
    {
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
}
