<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasFactory, Translatable, SoftDeletes;

    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $table = 'videos';
    protected $fillable = ['type', 'image', 'link', 'is_active'];

    public static $rules = [
        'title' => 'required|string',
        'type' => 'required|in:video_file,youtube,vimeo,external_link',
        'link' => 'required_if:type,youtube,vimeo,external_link',
    ];
}
