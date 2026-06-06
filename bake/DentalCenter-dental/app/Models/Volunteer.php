<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;
    public $guarded = [];
  
    protected $casts = [
        'available_days' => 'array'
    ];
    protected $hidden = ['created_at', 'updated_at'];

    
    public static $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'role' => 'nullable|string|max:255',
        'available_days' => 'nullable|array',
        'available_days.*' => 'string', // مثل: "Sunday"
        'notes' => 'nullable|string',
    ];
}
