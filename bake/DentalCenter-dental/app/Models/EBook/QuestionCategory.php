<?php

namespace App\Models\EBook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionCategory extends Model
{
    use HasFactory;

    protected $guarded = [];


    protected $table = 'question_categories';
    public static $rules = [

        'title' => 'required|string',
    ];
}
