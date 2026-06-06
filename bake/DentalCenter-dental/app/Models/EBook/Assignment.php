<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasFactory;

    protected $guarded = [];


    protected $table = 'assignments';
    public static $rules = [
        'title' => 'required|string',
        'file_path' => 'nullable|file',
        'description' => 'nullable|string',
        'expire_date' => 'nullable|date',
        'school_class_id' => 'required|exists:school_classes,id',
        'lesson_id' => 'nullable|exists:lessons,id',
        'quiz_id' => 'nullable|exists:quizzes,id',
    ];

    public function getFilePathAttribute($value)
    {
        return empty($value) ? null : asset($value);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }


}
