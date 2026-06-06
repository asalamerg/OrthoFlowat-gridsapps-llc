<?php

namespace App\Models\EBook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Skill extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $table = 'skills';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static $rules = [
        'title' => 'required|string|max:255',
        'is_active' => 'boolean',
    ];

    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_skills', 'skill_id', 'quiz_id');
    }
}
