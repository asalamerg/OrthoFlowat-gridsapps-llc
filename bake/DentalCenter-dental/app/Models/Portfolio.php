<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','text','client_name','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];

    public static $rules = [
            //'image' => 'required|image',
            'title' => 'required|string',
            'client_name' => 'required|string',
            'status' => 'required|string',
            'text' => 'required',
           // 'services_id' => 'required|exists:services,id',
            'website_link' => 'nullable',
            'start_date' => 'date',
            'submission_date' => 'date'
    ];
    public function services(){
        return $this->belongsTo('App\Models\Services','services_id');
    }

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

}
