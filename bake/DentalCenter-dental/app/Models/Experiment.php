<?php

namespace App\Models;

use App\Casts\JsonEncode;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class Experiment extends Model
{
    use HasFactory, SoftDeletes;
    use HasTags;


    protected $table = 'experiments';
    public $guarded = [];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
        'attributes'=>JsonEncode::class,
        'tools'=>JsonEncode::class,
        'stages'=>JsonEncode::class,
        'botles'=>JsonEncode::class,
        'settings'=>JsonEncode::class,
    ];
    public static $rules = [
        'title' => 'required|string',
        'lab_type_id' => 'required',
//        'image' => 'required|string',
        'order' => 'required',
        'status' => 'required',
    ];

    public function lab_type()
    {
        return $this->belongsTo(LabType::class, 'lab_type_id');
    }

    // get blogs where status == true
    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }
    // get image attribute
    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

    public function getStatus()
    {
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

}
