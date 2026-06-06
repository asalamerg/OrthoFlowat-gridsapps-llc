<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class FcmNotification extends Model
{
    use HasFactory;

    protected $table = 'fcm_notifications';
    public $guarded = [];
    protected $hidden = ['created_at','updated_at'];

    public static $rules = [ ];

    // get blogs where status == true
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    // get image attribute
    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

    public function getStatus(){
        return  Carbon::parse(strtotime($this->date))->gt(Carbon::now());
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

}
