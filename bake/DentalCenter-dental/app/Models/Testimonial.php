<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title','job','description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'rating' => 'integer',
        'featured' => 'boolean',
        'approved_at' => 'datetime',
    ];
    protected $table = 'testimonials';
    protected $fillable = [
        'title', 
        'job', 
        'image', 
        'description',
        'patient_id',
        'service_id',
        'doctor_id',
        'rating',
        'source',
        'video_url',
        'status',
        'featured',
        'approved_at'
    ];
    public static $rules = [
        'title' => 'required|string',
        'job' => 'required|string',
        'rating' => 'nullable|integer|min:1|max:5',
        'status' => 'nullable|in:pending,approved,rejected',
        'service_id' => 'nullable|exists:services,id',
        'doctor_id' => 'nullable|exists:doctors,id',
        'patient_id' => 'nullable|exists:patients,id',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->isDirty('status') && $model->status === 'approved' && is_null($model->approved_at)) {
                $model->approved_at = now();
            }
        });
    }

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

}
