<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class Blog extends Model implements TranslatableContract
{
    use HasFactory,Translatable,SoftDeletes;
    use HasTags;
    public $translationModel = BlogTranslation::class;
    protected $with = ['translations'];
    protected $table = 'blogs';
    public $guarded = [];
    protected $translatedAttributes = ['title','gallery','features','short_description','description','meta_keywords','meta_description'];
//    protected $fillable = ['is_translatable','views','image','order', 'status', 'publish_date', 'category_id'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required|string',
        'image' => 'required|string',
        'order' => 'required',
        'publish_date' => 'required|date_format:Y-m-d',
        'status' => 'required',
        'category_id' => 'required|exists:categories,id'
    ];

    // get blogs where status == true
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    // get image attribute
    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
    public function category(){
        return $this->belongsTo('App\Models\Category','category_id');
    }
}
