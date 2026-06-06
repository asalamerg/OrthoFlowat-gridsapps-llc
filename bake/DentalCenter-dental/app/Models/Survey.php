<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;

class Survey extends Model implements TranslatableContract
{
    use HasFactory, SoftDeletes, Translatable;

    public $guarded = ['id'];


    public $translatedAttributes = ['title', 'description', 'success_message'];

    protected $casts = [
        'allow_anonymous' => 'boolean',
        'allow_multiple' => 'boolean',
        'show_progress' => 'boolean',
        'randomize_questions' => 'boolean',
        'settings' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $hidden = ['deleted_at'];

    public static $rules = [
        'title' => 'required|string|max:255',
        'status' => 'in:draft,published,archived',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($survey) {
            if (empty($survey->slug)) {
                $survey->slug = Str::slug($survey->title) . '-' . Str::random(6);
            }
        });
    }

    /**
     * Get the questions for this survey
     */
    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class)->orderBy('order');
    }

    /**
     * Get the responses for this survey
     */
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    /**
     * Get completed responses
     */
    public function completedResponses()
    {
        return $this->hasMany(SurveyResponse::class)->where('is_complete', true);
    }

    /**
     * Get the admin who created this survey
     */
    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * Check if survey is active
     */
    public function isActive(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        $now = now();

        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        if ($this->end_date && $now->gt($this->end_date)) {
            return false;
        }

        if ($this->max_responses && $this->completedResponses()->count() >= $this->max_responses) {
            return false;
        }

        return true;
    }

    /**
     * Check if user can submit response
     */
    public function canUserSubmit($userId = null, $ipAddress = null): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        if ($this->allow_multiple) {
            return true;
        }

        $query = $this->responses()->where('is_complete', true);

        if ($userId) {
            return !$query->where('user_id', $userId)->exists();
        }

        if (!$this->allow_anonymous) {
            return false;
        }

        if ($ipAddress) {
            return !$query->where('ip_address', $ipAddress)->exists();
        }

        return true;
    }

    /**
     * Get completion rate
     */
    public function getCompletionRateAttribute(): float
    {
        $total = $this->responses()->count();
        if ($total === 0) {
            return 0;
        }
        $completed = $this->completedResponses()->count();
        return round(($completed / $total) * 100, 1);
    }

    /**
     * Get average duration in seconds
     */
    public function getAverageDurationAttribute(): ?int
    {
        return (int) $this->completedResponses()->avg('duration_seconds');
    }

    /**
     * Scope for published surveys
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for active surveys
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            });
    }

    /**
     * Get status badge
     */
    public function getStatusBadge(): string
    {
        return match ($this->status) {
            'draft' => '<span class="badge badge-secondary text-white">Draft</span>',
            'published' => '<span class="badge badge-success text-white">Published</span>',
            'archived' => '<span class="badge badge-warning text-white">Archived</span>',
            default => '<span class="badge badge-secondary text-white">Unknown</span>',
        };
    }

    /**
     * Clone survey with questions
     */
    public function duplicate(): Survey
    {
        $newSurvey = $this->replicate();
        $newSurvey->title = $this->title . ' (Copy)';
        $newSurvey->slug = Str::slug($newSurvey->title) . '-' . Str::random(6);
        $newSurvey->status = 'draft';
        $newSurvey->save();

        foreach ($this->questions as $question) {
            $newQuestion = $question->replicate();
            $newQuestion->survey_id = $newSurvey->id;
            $newQuestion->save();

            foreach ($question->options as $option) {
                $newOption = $option->replicate();
                $newOption->question_id = $newQuestion->id;
                $newOption->save();
            }
        }

        return $newSurvey;
    }
}
