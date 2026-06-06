<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['title', 'description', 'success_message'];
}
