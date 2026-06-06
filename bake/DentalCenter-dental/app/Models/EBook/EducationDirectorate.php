<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationDirectorate extends Model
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
    protected $table = 'education_directorates';
    public static $rules = [
        'country_id' => 'required|exists:countries,id',
        'city_id' => 'required|exists:cities,id',
        'phone' => 'required|unique:schools',
        'mobile' => 'nullable|unique:schools',
        'email' => 'required|email|unique:schools',
        'password' => 'required|min:6',
        'latitude' => 'required',
        'longitude' => 'required',
        'established_date' => 'required|date',
        'is_active' => 'required|in:0,1',
    ];



    public function schools()
    {
        return $this->belongsToMany(School::class, 'school_education_directorate');
    }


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
