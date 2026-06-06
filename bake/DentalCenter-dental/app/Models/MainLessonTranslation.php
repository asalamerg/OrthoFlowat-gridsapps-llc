<?php

namespace App\Models;

use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainLessonTranslation extends Model
{
    use HasFactory;

    protected $table = 'main_lesson_translations';
    protected $guarded = [];

}
