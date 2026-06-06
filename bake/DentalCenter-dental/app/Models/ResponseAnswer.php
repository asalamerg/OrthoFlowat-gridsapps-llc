<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponseAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id',
        'question_id',
        'option_id',
        'answer_text',
        'answer_file',
    ];

    /**
     * Get the response
     */
    public function response()
    {
        return $this->belongsTo(SurveyResponse::class, 'response_id');
    }

    /**
     * Get the question
     */
    public function question()
    {
        return $this->belongsTo(SurveyQuestion::class, 'question_id');
    }

    /**
     * Get the selected option
     */
    public function option()
    {
        return $this->belongsTo(QuestionOption::class, 'option_id');
    }

    /**
     * Get display value
     */
    public function getDisplayValueAttribute(): string
    {
        if ($this->option) {
            return $this->option->label;
        }

        if ($this->answer_file) {
            return '<a href="' . asset('storage/' . $this->answer_file) . '" target="_blank">View File</a>';
        }

        // For checkbox (multiple values stored as JSON)
        if ($this->question && $this->question->type === 'checkbox' && $this->answer_text) {
            $values = json_decode($this->answer_text, true);
            if (is_array($values)) {
                return implode(', ', $values);
            }
        }

        return $this->answer_text ?? '-';
    }
}
