<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory, Translatable;

    protected $fillable = [
        'question_id',
        'is_translatable',
        'value',
        'order',
        'is_other',
        'label',
    ];

    public $translatedAttributes = ['label'];

    protected $casts = [
        'is_other' => 'boolean',
        'is_translatable' => 'boolean',
    ];

    /**
     * Get the question
     */
    public function question()
    {
        return $this->belongsTo(SurveyQuestion::class, 'question_id');
    }

    /**
     * Get answers that selected this option
     */
    public function answers()
    {
        return $this->hasMany(ResponseAnswer::class, 'option_id');
    }

    /**
     * Get selection count
     */
    public function getSelectionCount(): int
    {
        return $this->answers()
            ->whereHas('response', function ($q) {
                $q->where('is_complete', true);
            })
            ->count();
    }
}
