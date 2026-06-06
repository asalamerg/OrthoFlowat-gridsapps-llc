<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobCategory extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['name', 'meta_keywords', 'meta_description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];

    // get faqs where status == true
    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }

    public function getStatus()
    {
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'category_id');
    }

    public static $rules = [
        'name' => 'required|string',
        'order' => 'required',
        'status' => 'required'
    ];

}
