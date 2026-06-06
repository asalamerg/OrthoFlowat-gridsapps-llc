<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Services extends Model
{
    use HasFactory, Translatable, SoftDeletes, HasTags;

    public $guarded  = [];
    protected $with  = ['translations'];

    protected $translatedAttributes = [
        'title', 'gallery', 'features', 'short_description',
        'icon', 'meta_keywords', 'meta_description', 'description', 'faq',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'is_translatable'  => 'boolean',
        'status'           => 'boolean',
        'isFeatured'       => 'boolean',
        'is_bookable'      => 'boolean',
        'price'            => 'decimal:2',
        'duration_minutes' => 'integer',
    ];

    public static $rules = [
        'title'      => 'required|string',
        '%faq%'      => 'nullable|array',
        'order'      => 'required',
        'status'     => 'required',
        'isFeatured' => 'required',
    ];

    // ── Auto-generate slug ────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Services $service) {
            if (empty($service->slug) && !empty($service->title)) {
                $service->slug = static::generateUniqueSlug($service->title);
            }
        });
    }

    protected static function generateUniqueSlug(string $title, int $excludeId = null): string
    {
        $base = Str::slug($title);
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

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function doctors()
    {
        return $this->belongsToMany(
            Doctor::class, 'doctor_service', 'service_id', 'doctor_id'
        );
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'related_service_id');
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }

    public function scopeBookable($q)
    {
        return $q->where('status', true)->where('is_bookable', true);
    }

    public function scopeFeatured($q)
    {
        return $q->where('isFeatured', true)->where('status', true);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function getImageAttribute($value)
    {
        return $value ?: null;
    }

    public function getFeatured(): string
    {
        return $this->isFeatured ? 'Featured' : 'Not Featured';
    }

    public function getStatus(): string
    {
        return $this->status ? 'Enabled' : 'Not Enabled';
    }

    public function getFormattedPriceAttribute(): string
    {
        if (!$this->price) return '—';
        return 'From ' . number_format($this->price, 2) . ' ILS';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
