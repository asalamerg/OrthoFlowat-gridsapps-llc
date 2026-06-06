<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestionTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['label', 'description', 'placeholder', 'default_value'];
}
