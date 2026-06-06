<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    public $translationModel=GalleryTranslation::class;
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','description','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];

    public static $rules = [
        'title' => 'required|string',
        'image' => 'required',
        'gallery_category_id' => 'required|exists:gallary_categories,id'
    ];

    public function category(){
        return $this->belongsTo('App\Models\GallaryCategory','gallery_category_id');
    }
    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }
}
