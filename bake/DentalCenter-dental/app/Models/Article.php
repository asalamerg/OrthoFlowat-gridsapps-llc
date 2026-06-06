<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','text','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'articles';
    protected $fillable = ['title','text','article_category_id','meta_keywords','meta_description'];
    public static $rules = [
        'title' => 'required|string',
        'text' => 'required|string',
        'article_category_id' => 'required|exists:article_categories,id'
    ];

    public function category(){
        return $this->belongsTo('App\Models\ArticleCategory','article_category_id');
    }
}
