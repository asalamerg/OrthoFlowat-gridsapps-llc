<?php

namespace App\Models\EBook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    use HasFactory;

    public $table = "attempt_answers";
    protected $guarded = [];

    public static $rules = [
        'answers' => 'required|array|min:1',
        'quiz_attempt_id' => 'required|exists:quiz_attempts,id',
        'answers.*.question_id' => 'required|exists:questions,id',
        'answers.*.given_answer' => 'required',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
