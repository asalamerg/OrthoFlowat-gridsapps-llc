<?php

namespace App\Models;

use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpeakLanguageTranslation extends Model
{
    use HasFactory;

    protected $table = 'speak_language_translations';
    protected $guarded = [];
    protected $casts = [
        'speak_list'=>JsonEncode::class
    ];
}
