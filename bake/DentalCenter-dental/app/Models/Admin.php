<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    protected $guard = 'admin';
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $guarded = [];
    protected $hidden = ['password'];

    public static $rules = [
        'name' => 'required|string',
        'email' => 'required|email|unique:admins',
        'password' => 'required_without:id|nullable|min:8',
    ];



    public function scopeSelection($q)
    {
        return $q->select(['id', 'name', 'email', 'role_id']);
    }


}
