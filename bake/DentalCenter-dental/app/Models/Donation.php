<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donation extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','content','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required|string',
        'image' => 'required',
        'content' => 'required|string',
        'goal_amount' => 'required|numeric',
        'minimum_amount' => 'required|numeric',
        'custom_amount' => 'required|numeric',
    ];

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }


}
