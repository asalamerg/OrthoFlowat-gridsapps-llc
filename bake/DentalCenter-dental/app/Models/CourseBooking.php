<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseBooking extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    protected $hidden = ['created_at','updated_at'];
    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }
    public function course(){
        return $this->belongsTo('App\Models\Course','course_id');
    }
}
