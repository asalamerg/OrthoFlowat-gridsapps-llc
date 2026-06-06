<?php

namespace App\Models\EBook;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookReport extends Model
{
    use HasFactory;
    public $table = "book_reports";
    protected $guarded = [];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function page()
    {
        return $this->belongsTo(BookPage::class, 'page_id');
    }

    public function page_section()
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
