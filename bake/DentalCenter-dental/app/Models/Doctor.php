<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Doctor extends Model
{
    use HasFactory, Translatable, SoftDeletes;

    protected $table = 'doctors';
    public $guarded  = [];
    protected $with  = ['translations'];

    protected $translatedAttributes = [
        'name', 'title', 'specialty', 'bio', 'education', 'certifications',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'status'                  => 'boolean',
        'is_bookable'             => 'boolean',
        'languages'               => 'array',
        'working_schedule'        => 'array',
        'consultation_duration'   => 'integer',
    ];

    public static $rules = [
        'name'   => 'required|string',
        'status' => 'required',
    ];

    // ── Auto-generate slug on save ────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Doctor $doctor) {
            if (empty($doctor->slug) && !empty($doctor->name)) {
                $doctor->slug = static::generateUniqueSlug($doctor->name);
            }
        });

        static::updating(function (Doctor $doctor) {
            if (empty($doctor->slug) && !empty($doctor->name)) {
                $doctor->slug = static::generateUniqueSlug($doctor->name, $doctor->id);
            }
        });
    }

    protected static function generateUniqueSlug(string $name, int $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;

        while (
            static::where('slug', $slug)
                  ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                  ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    // ── Relations ─────────────────────────────────────────────────────────

    /** Admin user account this doctor can log in with */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->belongsToMany(
            Services::class, 'doctor_service', 'doctor_id', 'service_id'
        );
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /** Polymorphic weekly schedule slots */
    public function schedules()
    {
        return $this->morphMany(Schedule::class, 'scheduleable');
    }

    /** Blocked dates / vacation days */
    public function vacations()
    {
        return $this->hasMany(DoctorVacation::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }

    public function scopeBookable($q)
    {
        return $q->where('status', true)->where('is_bookable', true);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Check whether a doctor is on vacation on a given date */
    public function isOnVacation(string $date): bool
    {
        return $this->vacations()
                    ->where('vacation_date', $date)
                    ->exists();
    }

    public function getImageAttribute($value)
    {
        return $value ?: null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
