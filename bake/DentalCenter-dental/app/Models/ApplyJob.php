<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplyJob extends Model
{
    use HasFactory;

    protected $table = 'apply_jobs';
    protected $fillable = ['name','job_id','file', 'phone', 'email', 'description','user_id'];
    public static $rules = [
        'name' => 'required|string',
        'job_id' => 'required|exists:jobs,id',
        'email' => 'required|email',
        'phone' => 'required' ,
    ];

}
