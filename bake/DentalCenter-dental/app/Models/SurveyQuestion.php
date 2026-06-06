<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveyQuestion extends Model
{
    use HasFactory, SoftDeletes, Translatable;

 
    public $guarded = ['id'];


    public $translatedAttributes = ['label', 'description', 'placeholder', 'default_value'];

    protected $casts = [
        'is_required' => 'boolean',
        'validation_rules' => 'array',
        'conditional_logic' => 'array',
        'settings' => 'array',
        'is_translatable' => 'boolean',
    ];

    protected $hidden = ['deleted_at'];

    /**
     * Question types
     */
    public const TYPES = [
        'text' => 'Text',
        'textarea' => 'Textarea',
        'email' => 'Email',
        'number' => 'Number',
        'radio' => 'Radio',
        'checkbox' => 'Checkbox',
        'select' => 'Select',
        'rating' => 'Rating',
        'yes_no' => 'Yes/No',
        'date' => 'Date',
        'file' => 'File Upload',
    ];

    /**
     * Types that require options
     */
    public const TYPES_WITH_OPTIONS = ['radio', 'checkbox', 'select'];

    /**
     * Get the survey
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Get the options
     */
    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id')->orderBy('order');
    }

    /**
     * Get the answers
     */
    public function answers()
    {
        return $this->hasMany(ResponseAnswer::class, 'question_id');
    }

    /**
     * Check if this question type requires options
     */
    public function hasOptions(): bool
    {
        return in_array($this->type, self::TYPES_WITH_OPTIONS);
    }

    /**
     * Get type label
     */
    public function getTypeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Get validation rules for this question
     */
    public function getValidationRulesArray(): array
    {
        $rules = [];

        if ($this->is_required) {
            $rules[] = 'required';
        } else {
            $rules[] = 'nullable';
        }

        switch ($this->type) {
            case 'email':
                $rules[] = 'email';
                break;
            case 'number':
                $rules[] = 'numeric';
                break;
            case 'date':
                $rules[] = 'date';
                break;
            case 'file':
                $rules[] = 'file';
                $rules[] = 'max:5120'; // 5MB
                break;
            case 'rating':
                $min = $this->settings['min'] ?? 1;
                $max = $this->settings['max'] ?? 5;
                $rules[] = "integer|min:{$min}|max:{$max}";
                break;
            case 'yes_no':
                $rules[] = 'in:yes,no';
                break;
            case 'radio':
            case 'select':
                if ($this->is_required) {
                    $optionValues = $this->options->pluck('value')->implode(',');
                    $rules[] = "in:{$optionValues}";
                }
                break;
            case 'checkbox':
                $rules = ['array'];
                break;
        }

        // Add custom validation rules
        if ($this->validation_rules) {
            $rules = array_merge($rules, (array) $this->validation_rules);
        }

        return $rules;
    }

    /**
     * Get analytics for this question
     */
    public function getAnalytics(): array
    {
        $answers = $this->answers()
            ->whereHas('response', function ($q) {
                $q->where('is_complete', true);
            })
            ->get();

        $total = $answers->count();

        if ($total === 0) {
            return ['total' => 0, 'data' => []];
        }

        switch ($this->type) {
            case 'rating':
                $avg = $answers->avg('answer_text');
                return [
                    'total' => $total,
                    'average' => round($avg, 2),
                    'distribution' => $answers->groupBy('answer_text')
                        ->map(fn($group) => $group->count())
                        ->toArray(),
                ];

            case 'yes_no':
            case 'radio':
            case 'select':
                return [
                    'total' => $total,
                    'distribution' => $answers->groupBy('answer_text')
                        ->map(fn($group) => [
                            'count' => $group->count(),
                            'percentage' => round(($group->count() / $total) * 100, 1),
                        ])
                        ->toArray(),
                ];

            case 'checkbox':
                $allValues = [];
                foreach ($answers as $answer) {
                    $values = json_decode($answer->answer_text, true) ?? [];
                    foreach ($values as $value) {
                        $allValues[] = $value;
                    }
                }
                $distribution = array_count_values($allValues);
                return [
                    'total' => $total,
                    'distribution' => collect($distribution)
                        ->map(fn($count) => [
                            'count' => $count,
                            'percentage' => round(($count / $total) * 100, 1),
                        ])
                        ->toArray(),
                ];

            default:
                return [
                    'total' => $total,
                    'answers' => $answers->pluck('answer_text')->toArray(),
                ];
        }
    }
}
