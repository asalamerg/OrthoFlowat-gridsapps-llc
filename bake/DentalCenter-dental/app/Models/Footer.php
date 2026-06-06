<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    use HasFactory,Translatable;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['footer_text','footer_newsletter_text','copy_right','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];

    public static $rules = [
        'footer_image' => 'image',
        'footer_text' => 'required|string',
        'footer_newsletter_text' => 'required|string',
        'facebook' => 'required|string',
        'instagram' => 'required|string',
        'youtube' => 'required|string',
        'linkedin' => 'required|string',
    ];
}
