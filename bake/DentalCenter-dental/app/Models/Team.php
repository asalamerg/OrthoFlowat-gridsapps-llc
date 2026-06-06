<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['name', 'job', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'social_media_list' => 'array',
        'educations' => 'array',
        'experience' => 'array',
        'honors_awards' => 'array',
        'skills' => 'array',
        'specialties' => 'array',
        'opening_times' => 'array',
    ];
    protected $table = 'teams';
    protected $fillable = ['name', 'job', 'image', 'phone', 'social_media_list', 'email', 'description', 'bio', 'experience', 'educations', 'honors_awards', 'skills', 'specialties', 'opening_times', 'address', 'years_of_experience'];
    public static $rules = [
        'name' => 'required|string',
        'job' => 'required|string',
        //'image' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
    ];
}
