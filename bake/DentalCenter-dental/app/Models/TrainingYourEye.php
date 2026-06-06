<?php

namespace App\Models;



use App\Casts\Json;
use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class TrainingYourEye extends Model
{
    use HasFactory,SoftDeletes;
    use HasTags;
    protected $table = 'training_your_eyes';
    public $guarded = [];
//    protected $translatedAttributes = ['title','gallery','features','short_description','description','meta_keywords','meta_description'];
//    protected $fillable = ['is_translatable','views','image','order', 'status', 'publish_date', 'category_id'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
        'type'=>'string'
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
            'zigzag_up_to_bottom'=>'Zigzag Up to Bottom',
            'zigzag_bottom_to_up'=>'Zigzag  Bottom to Up',
            'zigzag_left_to_right'=>'Zigzag  Left  to Right',
            'zigzag_right_to_left'=>'Zigzag  Right to Left',
        ];
    }

}
