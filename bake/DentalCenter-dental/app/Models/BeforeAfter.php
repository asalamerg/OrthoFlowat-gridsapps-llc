<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;

class BeforeAfter extends Model
{
    use HasFactory, Translatable, SoftDeletes, HasTags;

    public static $rules = [];

    protected $guarded = [];
    protected $with = ['translations', 'tags'];
    protected $translatedAttributes = ['title', 'description', 'case_notes', 'duration'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
        'consent_status' => 'boolean',
        'sort_order' => 'integer',
    ];
    protected $table = 'before_afters';
    protected $fillable = [
        'title',
        'description',
        'image_before',
        'image_after',
        'status',
        'service_id',
        'doctor_id',
        'patient_id',
        'patient_anonymous_label',
        'consent_status',
    ];

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function scopeVisible($query)
    {
        return $query->where('status', true)->where('visibility', 'public');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->latest();
    }
}
