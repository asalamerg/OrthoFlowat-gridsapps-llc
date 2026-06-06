<?php

namespace App\Models;



use App\Casts\Json;
use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class TrainingTool extends Model
{
    use HasFactory,SoftDeletes;
    use HasTags;
    protected $table = 'training_tools';
    public $guarded = [];
//    protected $translatedAttributes = ['title','gallery','features','short_description','description','meta_keywords','meta_description'];
//    protected $fillable = ['is_translatable','views','image','order', 'status', 'publish_date', 'category_id'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
        'type'=>Json::class
    ];
    public static $rules = [
        'title' => 'required|string',
        'image' => 'nullable|string',
        'order' => 'required',
        'type' => 'required',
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

    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

    public static function getAllTypes()
    {
        return [
            'scroll_up'=>'Scroll Up',
            'scroll_left'=>'Scroll Left',
            'scroll_right'=>'Scroll Right',
            'word_by_word'=>'Word By Word',
        ];
    }

}
