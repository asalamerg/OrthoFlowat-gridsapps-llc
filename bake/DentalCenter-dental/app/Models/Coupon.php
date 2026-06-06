<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
    public static $rules = [
        'name' => 'required|string',
        'value' => 'required|string',
        'type' => 'required|string',
        'start_date'    => 'required|date',
        'end_date'      => 'required|date|after_or_equal:start_date',
        'discount' => 'required',
        'status' => 'required'
    ];



}
