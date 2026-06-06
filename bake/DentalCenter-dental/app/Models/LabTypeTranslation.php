<?php

namespace App\Models;

use App\Casts\JsonEncode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTypeTranslation extends Model
{
    use HasFactory;

    protected $table = 'lab_type_translations';
    protected $guarded = [];

}
