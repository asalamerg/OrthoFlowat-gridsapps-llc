<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quiz extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'is_active' => 'boolean',
    ];
    protected $table = 'quizzes';
    public static $rules = [
        'title' => 'required',
        'per_q_mark' => 'required|min:1|integer',
        'timer' => 'required|min:1|integer',
        'show_ans' => 'required|in:0,1',
        'is_active' => 'required|in:0,1',
        'question_category_id' => 'nullable|exists:question_categories,id',
        'skills' => 'nullable|array',
        'skills.*' => 'exists:skills,id',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

    public function questionCategory()
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'quiz_skills', 'quiz_id', 'skill_id');
    }
}
