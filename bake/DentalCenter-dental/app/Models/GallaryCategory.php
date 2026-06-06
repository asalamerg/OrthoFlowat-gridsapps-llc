<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GallaryCategory extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $table="gallary_categories";
    protected $with = ['translations'];
    protected $translatedAttributes = ['name','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    public static $rules = [
        'name' => 'required|string',
        'status' => 'in:0,1',
    ];

    public function galleries(){
        return $this->hasMany(Gallery::class,'gallery_category_id');
    }
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
}
