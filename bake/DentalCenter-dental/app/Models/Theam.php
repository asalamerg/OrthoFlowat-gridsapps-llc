<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Theam extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = ['status' => 'boolean'];
    // get theams where status == true
    public function scopeStatus($q){
        return $q->where('status',true);
    }

    public function getStatus(){
        return $this->status == 1 ? 'Active' : 'De active';
    }
}
