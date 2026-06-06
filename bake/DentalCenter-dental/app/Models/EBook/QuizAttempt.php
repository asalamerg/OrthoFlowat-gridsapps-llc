<?php

namespace App\Models\EBook;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasFactory;
    public $table = "quiz_attempts";
    protected $guarded = [];

    public static $rules = [
//        'page_section_id' => 'required|exists:page_sections,id',

    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function page_section()
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }


}
