<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static $rules = [
        'channel'       => 'required|in:sms,email,whatsapp,push,system',
        'message'       => 'required|string|max:2000',
        'status'        => 'required|in:sent,failed',
        'patient_id'    => 'nullable|exists:patients,id',
        'appointment_id'=> 'nullable|exists:appointments,id',
        'template_name' => 'nullable|string|max:100',
        'phone_number'  => 'nullable|string|max:30',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    /** System user (admin) who triggered this notification */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Patient who received this notification */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /** Appointment this notification was about */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeWhatsapp($q)
    {
        return $q->where('channel', 'whatsapp');
    }

    public function scopeFailed($q)
    {
        return $q->where('status', 'failed');
    }

    public function scopeForPatient($q, int $patientId)
    {
        return $q->where('patient_id', $patientId);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function getChannelIconAttribute(): string
    {
        return match ($this->channel) {
            'whatsapp' => 'fab fa-whatsapp text-success',
            'sms'      => 'fas fa-sms text-info',
            'email'    => 'fas fa-envelope text-primary',
            'push'     => 'fas fa-mobile-alt text-warning',
            'system'   => 'fas fa-cog text-secondary',
            default    => 'fas fa-bell',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status === 'sent' ? 'success' : 'danger';
    }

    // ── Factory helper — called by WhatsAppService ─────────────────────────

    public static function logSend(
        string  $channel,
        string  $message,
        string  $status,
        ?int    $patientId     = null,
        ?int    $appointmentId = null,
        ?string $templateName  = null,
        ?string $phoneNumber   = null
    ): self {
        return static::create([
            'channel'        => $channel,
            'message'        => $message,
            'status'         => $status,
            'patient_id'     => $patientId,
            'appointment_id' => $appointmentId,
            'template_name'  => $templateName,
            'phone_number'   => $phoneNumber,
        ]);
    }
}
