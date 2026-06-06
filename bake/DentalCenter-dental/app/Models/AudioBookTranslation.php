<?php

namespace App\Models;

use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudioBookTranslation extends Model
{
    use HasFactory;

    protected $table = 'audio_book_translations';
    protected $guarded = [];
    protected $casts = [
        'audio_list'=>JsonEncode::class
    ];
}
