<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'due_date'     => 'date',
        'completed_at' => 'datetime',
    ];

    // Types
    const TYPE_POST_VISIT         = 'post_visit';
    const TYPE_MISSED_APPOINTMENT = 'missed_appointment';
    const TYPE_PRE_APPOINTMENT    = 'pre_appointment';
    const TYPE_MANUAL             = 'manual';

    // Channels
    const CHANNEL_WHATSAPP  = 'whatsapp';
    const CHANNEL_PHONE     = 'phone';
    const CHANNEL_EMAIL     = 'email';
    const CHANNEL_IN_PERSON = 'in_person';

    // Lifecycle statuses
    const STATUS_PENDING     = 'pending';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED   = 'completed';
    const STATUS_CANCELLED   = 'cancelled';

    public static $rules = [
        'patient_id'     => 'required|exists:patients,id',
        'appointment_id' => 'nullable|exists:appointments,id',
        'type'           => 'required|in:post_visit,missed_appointment,pre_appointment,manual',
        'channel'        => 'required|in:whatsapp,phone,email,in_person',
        'status'         => 'required|in:pending,in_progress,completed,cancelled',
        'due_date'       => 'required|date',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopePending($q)
    {
        return $q->where('status', self::STATUS_PENDING);
    }

    public function scopeOverdue($q)
    {
        return $q->where('status', self::STATUS_PENDING)
                 ->where('due_date', '<', today());
    }

    public function scopeDueToday($q)
    {
        return $q->where('status', self::STATUS_PENDING)
                 ->whereDate('due_date', today());
    }

    public function scopeByType($q, string $type)
    {
        return $q->where('type', $type);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function complete(string $result = null): bool
    {
        return $this->update([
            'status'       => self::STATUS_COMPLETED,
            'completed_at' => now(),
            'result'       => $result,
        ]);
    }

    public function isOverdue(): bool
    {
        return $this->status === self::STATUS_PENDING
            && $this->due_date->isPast();
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'warning',
            'in_progress' => 'info',
            'completed'   => 'success',
            'cancelled'   => 'secondary',
            default       => 'secondary',
        };
    }

    public function getChannelIconAttribute(): string
    {
        return match ($this->channel) {
            'whatsapp'  => 'fab fa-whatsapp',
            'phone'     => 'fas fa-phone',
            'email'     => 'fas fa-envelope',
            'in_person' => 'fas fa-user',
            default     => 'fas fa-comment',
        };
    }

    // ── Factory method — called by AppointmentController ─────────────────

    /** Auto-create a follow-up after appointment completion */
    public static function createForCompletedAppointment(
        Appointment $appointment,
        int $daysAfter = 3
    ): self {
        return static::create([
            'patient_id'     => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'type'           => self::TYPE_POST_VISIT,
            'channel'        => self::CHANNEL_WHATSAPP,
            'status'         => self::STATUS_PENDING,
            'due_date'       => now()->addDays($daysAfter)->toDateString(),
            'notes'          => 'Auto-created after appointment #' . $appointment->id,
        ]);
    }

    /** Auto-create a follow-up after a no-show */
    public static function createForNoShow(Appointment $appointment): self
    {
        return static::create([
            'patient_id'     => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'type'           => self::TYPE_MISSED_APPOINTMENT,
            'channel'        => self::CHANNEL_WHATSAPP,
            'status'         => self::STATUS_PENDING,
            'due_date'       => now()->addDay()->toDateString(),
            'notes'          => 'Patient missed appointment #' . $appointment->id,
        ]);
    }
}
