<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Highlight extends Model
{
    use HasFactory;

    protected $guarded = [];


    protected $table = 'highlights';
    public static $rules = [

        'description' => 'required|string',
        'page_section_id' => 'required|exists:page_sections,id',
    ];


    public function page_section()
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

}
