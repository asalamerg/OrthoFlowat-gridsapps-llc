<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'appointments';
    public $guarded = [];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'date'           => 'date',
        'start_time'     => 'datetime:H:i',
        'end_time'       => 'datetime:H:i',
        'completed_at'   => 'datetime',
        'no_show_at'     => 'datetime',
        'follow_up_due'  => 'boolean',
        'reminder_flags' => 'array',
        'status_history' => 'array',
    ];

    // All valid status values — mirrors the DB enum
    const STATUS_PENDING      = 'pending';
    const STATUS_CONFIRMED    = 'confirmed';
    const STATUS_COMPLETED    = 'completed';
    const STATUS_CANCELLED    = 'cancelled';
    const STATUS_NO_SHOW      = 'no_show';
    const STATUS_RESCHEDULED  = 'rescheduled';

    const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
        self::STATUS_NO_SHOW,
        self::STATUS_RESCHEDULED,
    ];

    // Status labels for display (AR + EN via trans())
    public static function statusLabel(string $status): string
    {
        $labels = [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'completed'   => 'Completed',
            'cancelled'   => 'Cancelled',
            'no_show'     => 'No Show',
            'rescheduled' => 'Rescheduled',
        ];

        return $labels[$status] ?? ucfirst($status);
    }

    // Status badge color for UI
    public static function statusColor(string $status): string
    {
        return match ($status) {
            'pending'     => 'warning',
            'confirmed'   => 'info',
            'completed'   => 'success',
            'cancelled'   => 'danger',
            'no_show'     => 'secondary',
            'rescheduled' => 'primary',
            default       => 'secondary',
        };
    }

    public static $rules = [
        'client_name'  => 'nullable|string',
        'client_email' => 'nullable|email',
        'client_phone' => 'nullable|string',
        'status'       => 'required|in:pending,confirmed,completed,cancelled,no_show,rescheduled',
        'date'         => 'nullable|date',
        'start_time'   => 'nullable',
        'end_time'     => 'nullable',
    ];

    // ── Relations ────────────────────────────────────────────────────────

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function relatedService()
    {
        return $this->belongsTo(Services::class, 'related_service_id');
    }

    /** Follow-up tasks generated from this appointment */
    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    /** Dental invoice linked to this appointment */
    public function dentalInvoice()
    {
        return $this->hasOne(DentalInvoice::class);
    }

    /** WhatsApp / notification logs sent for this appointment */
    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopeToday($q)
    {
        return $q->whereDate('date', today());
    }

    public function scopeUpcoming($q)
    {
        return $q->whereDate('date', '>=', today())
                 ->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function scopeByStatus($q, string $status)
    {
        return $q->where('status', $status);
    }

    public function scopePendingFollowUp($q)
    {
        return $q->where('follow_up_due', true)
                 ->where('status', self::STATUS_NO_SHOW);
    }

    // ── Status transition helpers ─────────────────────────────────────────

    public function markCompleted(): bool
    {
        return $this->update([
            'status'       => self::STATUS_COMPLETED,
            'completed_at' => now(),
            'follow_up_due' => true,
        ]);
    }

    public function markNoShow(): bool
    {
        return $this->update([
            'status'        => self::STATUS_NO_SHOW,
            'no_show_at'    => now(),
            'follow_up_due' => true,
        ]);
    }

    public function markConfirmed(): bool
    {
        return $this->update(['status' => self::STATUS_CONFIRMED]);
    }

    public function markCancelled(): bool
    {
        return $this->update(['status' => self::STATUS_CANCELLED]);
    }

    // ── Attribute helpers ─────────────────────────────────────────────────

    public function getImageAttribute($value)
    {
        return $value ?: null;
    }

    public function getFormattedTimeAttribute(): string
    {
        if (!$this->start_time) return '—';

        return \Carbon\Carbon::parse($this->start_time)->format('h:i A');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabel($this->status);
    }
}
