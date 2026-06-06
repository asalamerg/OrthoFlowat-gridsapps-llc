<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory, Translatable;
    protected $guarded = [];
    protected $hidden = ['created_at', 'updated_at'];
    // translated
//    protected $with = [];
    public $translatedAttributes = ['value', 'meta_keywords', 'meta_description'];
    protected $casts = [
        'is_translatable' => 'boolean'
    ];

    public static $rules = [];


}
