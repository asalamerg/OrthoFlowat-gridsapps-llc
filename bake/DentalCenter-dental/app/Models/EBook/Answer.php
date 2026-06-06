<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Answer extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required',
        'answer_img'=>'required_if:answer_view_format,image,text_image'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

    static function checkQuestionsTypeCanAddManyAnswers($type)
    {

        switch ($type) {
            case Question::$QUESTION_TYPE_TRUE_FALSE :
                return false;
                break;
            default:
                return true;
        }
    }

    static function getAllAnswerViewFormat()
    {
        return [
            'text' => __('EBook/answers.text') ,
            'image' =>__('EBook/answers.image') ,
            'text_image' => __('EBook/answers.text_image'),

        ];
    } static function getAllMatchType()
    {
        return [
            'right' => __('EBook/answers.right') ,
            'left' =>__('EBook/answers.left') ,

        ];
    }
}
