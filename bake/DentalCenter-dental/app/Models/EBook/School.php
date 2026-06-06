<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description','bio','address'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'is_active' => 'boolean',
    ];
    protected $table = 'schools';
    public static $rules = [
        'country_id' => 'required|exists:countries,id',
        'city_id' => 'required|exists:cities,id',
        'level_ids' => 'required|array|min:1|exists:levels,id',
//        'school_privacy_ids' => 'required|array|min:1|exists:school_privacies,id',
        'phone' => 'required|unique:schools',
        'mobile' => 'nullable|unique:schools',
        'email' => 'required|email|unique:schools',
        'password' => 'required|min:6',
        'latitude' => 'required',
        'longitude' => 'required',
        'gender_type' => 'required|in:male,female,both',
        'established_date' => 'required|date',
        'is_active' => 'required|in:0,1',
    ];

    public function levels()
    {
        return $this->belongsToMany(Level::class, 'level_school');
    }

//    public function school_peculiarities()
//    {
//        return $this->belongsToMany(SchoolPrivacy::class, 'school_privacy_school');
//    }


    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }



    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
