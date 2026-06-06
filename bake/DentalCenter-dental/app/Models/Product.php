<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Digikraaft\ReviewRating\Traits\HasReviewRating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    use HasReviewRating;

    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','description','summary','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];

    public static $rules = [
//        'images' => 'required|array|min:1',
        'title' => 'required|string',
        'summary' => 'required|string',
        'description' => 'required|string',
        'current_price' => 'required',
        'previous_price' => 'required',
        'product_category_id' => 'required|exists:product_categories,id',
        'status' => 'required',
    ];

    // get categories where status == true
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

    public function category(){
        return $this->belongsTo('App\Models\ProductCategory','product_category_id');
    }


    public function averageRating(?int $round = null, ?Carbon $from = null, ?Carbon $to = null): ?float
    {
        if ($round) {
            if (!$from && !$to) {
                return round($this->reviews()->avg('rating'), $round);
            }

            return round($this->reviews()
                ->whereBetween('created_at', [$from->toDateTimeString(), $to->toDateTimeString()])
                ->avg('rating'), $round);
        }

        if (!$from && !$to) {
            return $this->reviews()->avg('rating');
        }

        return $this->reviews()
            ->whereBetween(
                'created_at',
                [$from->toDateTimeString(), $to->toDateTimeString()]
            )
            ->avg('rating');
    }

//    public function images(){
//        return $this->hasMany('App\Models\ProductImages','product_id');
//    }
}
