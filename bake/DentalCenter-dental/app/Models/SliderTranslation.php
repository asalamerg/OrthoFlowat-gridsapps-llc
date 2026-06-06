<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderTranslation extends Model
{
    use HasFactory;

    protected $table = 'slider_translations';
    protected $guarded=[];
//    protected $fillable = ['title','meta_keywords','meta_description', 'description'];
}
