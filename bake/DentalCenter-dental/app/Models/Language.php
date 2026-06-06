<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory,Translatable;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['name','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'is_active' => 'boolean',
    ];


    public static $rules = [
        'name' => 'required|string',
        'abbr' => 'required|string',
        'key' => 'required',
        'direction' => 'required|in:ltr,rtl',
        'is_active' => 'required|in:0,1',

    ];

    public static function getDirectionTypes()
    {
        return [
            'ltr'=>trans('languages.direction.ltr'),
            'rtl'=>trans('languages.direction.rtl'),
        ];
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

    public static function getActiveLanguagesCode()
    {
        return Language::Active()->get()->pluck('abbr')->toArray();
    }



}
