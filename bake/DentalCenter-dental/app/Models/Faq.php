<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['question','answer','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    protected $fillable = ['question', 'answer','meta_keywords','meta_description', 'status', 'order', 'category_id'];
    public static $rules = [
        'question' => 'required|string', 
    ];

    // get faqs where status == true
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }
    public function category(){
        return $this->belongsTo('App\Models\Category','category_id');
    }
}
