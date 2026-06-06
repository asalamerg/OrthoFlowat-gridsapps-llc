<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestQuote extends Model
{
    use HasFactory;
    protected $guarded = [];


    protected $casts = [
        'selectedDays' => 'array',
    ];

    public static $rules = [
        'firstName' => 'required|string',
        'lastName' => 'required|string',
        'email' => 'required|email',
        'phone' => 'required|string',
        'birthDate' => 'required|date',
        'treatment' => 'required|string',
        'selectedDays' => 'required|array',
    ];
    public static $fields = [
        'firstName', 'lastName', 'phone', 'email', 'birthDate', 'treatment', 'selectedDays', 'created_at'
    ];

    public function getCreatedAtAttribute($date)
    {
        return \Carbon\Carbon::parse($date)->format('Y-m-d H:i');
    }

}
