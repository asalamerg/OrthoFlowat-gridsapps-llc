<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $hidden = ['created_at','updated_at'];
    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }
    public function event(){
        return $this->belongsTo('App\Models\Event','event_id');
    }
}
