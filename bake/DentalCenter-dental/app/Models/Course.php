<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Digikraaft\ReviewRating\Traits\HasReviewRating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    use HasReviewRating;

    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','summary','overview','instructor_details','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    public static $rules = [
        'image' => 'required',
        'course_category_id' => 'required|exists:course_categories,id',
        'course_duration' => 'required',
        'current_price' => 'required',
        'previous_price' => 'required',
        'course_video' => 'required',
        'instructor_name' => 'required|string',
        'instructor_occupation' => 'required',
        'title' => 'required|string',
        'summary' => 'required|string',
        'overview' => 'required|string',
        'instructor_details' => 'required|string',
    ];


    public function category(){
        return $this->belongsTo('App\Models\CourseCategory','course_category_id');
    }

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }


    public function averageRating(?int $round = null, ?Carbon $from = null, ?Carbon $to = null): ?float
    {
        if ($round) {
            if (!$from && !$to) {
                return round($this->reviews()->avg('rating'), $round);
            }

            return round($this->reviews()
                ->whereBetween('created_at', [$from->toDateTimeString(), $to->toDateTimeString()])
                ->avg('rating'), $round);
        }

        if (!$from && !$to) {
            return $this->reviews()->avg('rating');
        }

        return $this->reviews()
            ->whereBetween(
                'created_at',
                [$from->toDateTimeString(), $to->toDateTimeString()]
            )
            ->avg('rating');
    }


}
