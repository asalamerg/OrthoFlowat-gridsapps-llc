<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory,Translatable;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['form_title','form_subtitle','address','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];

    public static $rules = [
        'name' => 'required|string',
        'form_title' => 'required|string',
        'form_subtitle' => 'required|string',
        'address' => 'required|string',
        'email' => 'required|email',
        'phone_number' => 'required|string',
    ];
}
