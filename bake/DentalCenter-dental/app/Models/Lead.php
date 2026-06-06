<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'converted_at' => 'datetime',
    ];

    // Pipeline stages — mirrors the Kanban board columns
    const STATUS_NEW        = 'new';
    const STATUS_CONTACTED  = 'contacted';
    const STATUS_INTERESTED = 'interested';
    const STATUS_BOOKED     = 'booked';
    const STATUS_CONVERTED  = 'converted';
    const STATUS_LOST       = 'lost';

    const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_CONTACTED,
        self::STATUS_INTERESTED,
        self::STATUS_BOOKED,
        self::STATUS_CONVERTED,
        self::STATUS_LOST,
    ];

    // Where the lead came from
    const SOURCES = [
        'contact_form',
        'booking_form',
        'survey',
        'whatsapp',
        'walk_in',
        'referral',
        'social_media',
        'other',
    ];

    public static $rules = [
        'name'   => 'required|string|max:255',
        'phone'  => 'required|string|max:30',
        'email'  => 'nullable|email|max:255',
        'source' => 'required|in:contact_form,booking_form,survey,whatsapp,walk_in,referral,social_media,other',
        'status' => 'required|in:new,contacted,interested,booked,converted,lost',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    /** Admin staff member handling this lead */
    public function assignedTo()
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    /** Patient record created when this lead was converted */
    public function convertedPatient()
    {
        return $this->belongsTo(Patient::class, 'converted_patient_id');
    }

    /** Activity notes log */
    public function notes()
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeByStatus($q, string $status)
    {
        return $q->where('status', $status);
    }

    public function scopeUnassigned($q)
    {
        return $q->whereNull('assigned_to');
    }

    public function scopeActive($q)
    {
        return $q->whereNotIn('status', [self::STATUS_CONVERTED, self::STATUS_LOST]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function isConverted(): bool
    {
        return $this->status === self::STATUS_CONVERTED;
    }

    /** Convert this lead into a Patient record */
    public function convertToPatient(array $extra = []): Patient
    {
        $patient = Patient::create(array_merge([
            'name'    => $this->name,
            'phone'   => $this->phone,
            'email'   => $this->email,
            'lead_id' => $this->id,
            'status'  => 'active',
        ], $extra));

        $this->update([
            'status'               => self::STATUS_CONVERTED,
            'converted_patient_id' => $patient->id,
            'converted_at'         => now(),
        ]);

        return $patient;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new'        => 'secondary',
            'contacted'  => 'info',
            'interested' => 'warning',
            'booked'     => 'primary',
            'converted'  => 'success',
            'lost'       => 'danger',
            default      => 'secondary',
        };
    }
}
