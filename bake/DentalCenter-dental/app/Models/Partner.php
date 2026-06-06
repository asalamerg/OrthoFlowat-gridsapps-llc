<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'partners';
    protected $fillable = ['title', 'link', 'image', 'description'];
    public static $rules = [
        'title' => 'required|string',
        'link' => 'required',
        //'image' => 'required', 
    ];
  
}
