<?php

namespace App\Models\EBook;


use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentParent  extends  Authenticatable implements JWTSubject
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];

    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'parents';
    public static $rules = [
        'country_id' => 'required|exists:countries,id',
        'city_id' => 'required|exists:cities,id',
        'name' => 'required',
        'email' => 'required|email|unique:teachers',
        'password' => 'required|min:6',
        'phone' => 'required|unique:parents',
        'gender' => 'required|in:male,female',
        'birth_date' => 'required|date',
        'is_active' => 'required|in:0,1',
    ];


    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_parent','parent_id','student_id');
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


}
