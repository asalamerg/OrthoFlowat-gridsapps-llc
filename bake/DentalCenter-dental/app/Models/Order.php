<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = ['status' => 'boolean'];

    public function details(){
        return $this->hasMany('App\Models\OrderDetails','order_id');
    }

    public function user(){
        return $this->belongsTo('App\Models\User','order_id');
    }
}
