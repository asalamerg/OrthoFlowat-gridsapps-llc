<?php

namespace App\Models\EBook;

use App\Models\Conversation;
use App\Models\EBook\Country;
use App\Models\SpeakLanguage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Paddle\Billable;
use Overtrue\LaravelFavorite\Traits\Favoriter;
use Rinvex\Subscriptions\Traits\HasSubscriptions;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Student extends  Authenticatable implements JWTSubject
{
    use HasFactory;
    use HasSubscriptions;
    use Favoriter;
    //use Billable;

    protected $guarded = [];
    protected $hidden = ['password'];

    protected $casts = [
        'last_voice_reset_at' => 'datetime',

    ];
    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id');
    }

    public function school_class()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function parents()
    {
        return $this->belongsToMany(StudentParent::class, 'student_parent', 'student_id', 'parent_id');
    }

    public function lessons()
    {
        return $this->belongsToMany(SpeakLanguage::class, 'lesson_student', 'student_id', 'lesson_id');
    }

    public static $rules = [
        'country_id' => 'required|exists:countries,id',
        'city_id' => 'required|exists:cities,id',
        'semester_id' => 'nullable|exists:semesters,id',
        'level_id' => 'nullable|exists:levels,id',
        'school_class_id' => 'nullable|exists:school_classes,id',
        'username' => 'nullable|unique:students',
        'name' => 'required',
        'email' => 'required|email|unique:students',
        'password' => 'sometimes|required|min:6',
        'phone' => 'nullable|min:0',
        'gender' => 'required|in:male,female',
        'birth_date' => 'nullable|date',
        'is_active' => 'nullable|in:0,1',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }
}
