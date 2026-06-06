<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;
    public $guarded = [];
  
    protected $casts = [
        'available_days' => 'array'
    ];
    protected $hidden = ['created_at', 'updated_at'];

    
    public static $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:20',
        'type' => 'required|in:beneficiary,donor,visitor',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
        'status' => 'in:open,in_progress,resolved',
    ];
}
