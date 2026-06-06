<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class AudioBook extends Model implements TranslatableContract
{
    use HasFactory,Translatable,SoftDeletes;
    use HasTags;
    public $translationModel = AudioBookTranslation::class;
    protected $with = ['translations'];
    protected $table = 'audio_books';
    public $guarded = [];
    protected $translatedAttributes = ['title','gallery','features','audio_list','short_description','description','meta_keywords','meta_description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required|string',
//        'image' => 'required|string',
        'order' => 'required',
        'publish_date' => 'required|date_format:Y-m-d',
        'status' => 'required',
    ];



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
    public function getCoverAttribute($value)
    {
        return $value ? $value : null;
    }

    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

}
