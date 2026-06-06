<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    public $guarded = [];
    protected $with = ['translations'];
    protected $table = 'categories';
    protected $translatedAttributes = ['name', 'meta_keywords', 'meta_description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
        'isFeatured' => 'boolean'
    ];

    public static $rules = [
        'name' => 'required|string',
        //'image' => 'required|image',
        'order' => 'required',
        'status' => 'required',
        'isFeatured' => 'required'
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

    public function getFeatured()
    {
        return $this->isFeatured == 1 ? 'Featured' : 'Not Featured';
    }

    public function getStatus()
    {
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
    public function blogs(){
        return $this->hasMany(Blog::class,'category_id');
    }
}
