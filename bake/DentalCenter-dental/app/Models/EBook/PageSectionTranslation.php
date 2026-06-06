<?php

namespace App\Models\EBook;

use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSectionTranslation extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'speak_list'=>JsonEncode::class
    ];
}
