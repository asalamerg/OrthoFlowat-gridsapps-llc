<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class Slider extends Model implements TranslatableContract
{
    use HasFactory, Translatable, SoftDeletes;
//    use HasTags;
    public $translationModel = SliderTranslation::class;
    protected $with = ['translations'];
    protected $table = 'sliders';
    protected $guarded = [];
    protected $translatedAttributes = ['title', 'description', 'meta_keywords', 'meta_description'];
//    protected $fillable = ['icon', 'image', 'description', 'order', 'status', 'link'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required|string',
        'image' => 'nullable|string',
        'status' => 'required',
    ];

    // get sliders where status == true
    public function scopeActive($q)
    {
        return $q->where('status', true);
    }

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

    // get image2 attribute
    public function getImage2Attribute($value)
    {
        return $value ? $value : null;
    }

    // get Background attribute
    public function getBackgroundAttribute($value)
    {
        return $value ? $value : null;
    }


}
