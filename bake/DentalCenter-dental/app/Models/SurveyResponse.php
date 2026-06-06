<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'user_id',
        'ip_address',
        'user_agent',
        'started_at',
        'completed_at',
        'duration_seconds',
        'is_complete',
        'metadata',
    ];

    protected $casts = [
        'is_complete' => 'boolean',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the survey
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the answers
     */
    public function answers()
    {
        return $this->hasMany(ResponseAnswer::class, 'response_id');
    }

    /**
     * Scope for complete responses
     */
    public function scopeComplete($query)
    {
        return $query->where('is_complete', true);
    }

    /**
     * Scope for incomplete responses
     */
    public function scopeIncomplete($query)
    {
        return $query->where('is_complete', false);
    }

    /**
     * Mark as complete
     */
    public function markAsComplete(): void
    {
        $this->is_complete = true;
        $this->completed_at = now();

        if ($this->started_at) {
            $this->duration_seconds = $this->started_at->diffInSeconds(now());
        }

        $this->save();
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute(): string
    {
        if (!$this->duration_seconds) {
            return '-';
        }

        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;

        if ($minutes > 0) {
            return "{$minutes}m {$seconds}s";
        }

        return "{$seconds}s";
    }

    /**
     * Get respondent name
     */
    public function getRespondentNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }

        return 'Anonymous';
    }

    /**
     * Get answer for a specific question
     */
    public function getAnswerForQuestion($questionId)
    {
        return $this->answers->where('question_id', $questionId)->first();
    }
}
