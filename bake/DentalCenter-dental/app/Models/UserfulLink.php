<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserfulLink extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    public $translationModel=UserfulLinkTranslation::class;
    protected $with = ['translations'];
    protected $translatedAttributes = ['name','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    public static $rules = [
        'name' => 'required|string',
        'url' => 'required'
    ];


}
