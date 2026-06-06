<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = [
        'title','employment_status','job_responsibilities','skills','description','educational_requirements','experience_requirements','job_location',
        'read_before_apply','meta_keywords','meta_description'
    ];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];

    public static $rules = [
        'order' => 'required',
        'application_deadline' => 'required',
        'experience_in_years' => 'required',
        'salary' => 'required',
        'email' => 'required|email',
        'status' => 'required',
        'category_id' => 'required|exists:job_categories,id',
        'title' => 'required',
        'employment_status' => 'required',
        'job_responsibilities' => 'required',
        'educational_requirements' => 'required',
        'experience_requirements' => 'required',
        'job_location' => 'required',
        'read_before_apply' => 'required'
    ];
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
    public function category(){
        return $this->belongsTo('App\Models\JobCategory','category_id');
    }
    // get image attribute
    public function getPhotoAttribute($value)
    {
        return $value ? $value : null;
    }
}
