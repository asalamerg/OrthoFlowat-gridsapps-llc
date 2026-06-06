<?php
// ═══════════════════════════════════════════════════════════════
// WhatsApp Jobs — 4 jobs in one file for easier deployment.
// Split into separate files if your team prefers it.
// ═══════════════════════════════════════════════════════════════

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

// ── 1. Appointment Confirmation ───────────────────────────────────────────

class SendAppointmentConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(public Appointment $appointment) {}

    public function handle(WhatsAppService $whatsApp): void
    {
        try {
            $this->appointment->loadMissing(['patient', 'doctor', 'relatedService']);
            $whatsApp->sendConfirmation($this->appointment);
        } catch (\Throwable $e) {
            Log::error('SendAppointmentConfirmationJob failed: ' . $e->getMessage(), [
                'appointment_id' => $this->appointment->id,
            ]);
            $this->fail($e);
        }
    }
}

// ── 2. Appointment Reminder (24h before) ─────────────────────────────────

class SendAppointmentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(public Appointment $appointment) {}

    public function handle(WhatsAppService $whatsApp): void
    {
        // Skip if the appointment is no longer active
        if (!in_array($this->appointment->status, ['pending', 'confirmed'])) {
            return;
        }

        try {
            $this->appointment->loadMissing(['patient', 'doctor', 'relatedService']);
            $whatsApp->sendReminder($this->appointment);
        } catch (\Throwable $e) {
            Log::error('SendAppointmentReminderJob failed: ' . $e->getMessage(), [
                'appointment_id' => $this->appointment->id,
            ]);
            $this->fail($e);
        }
    }
}

// ── 3. Reschedule Notification ────────────────────────────────────────────

class SendRescheduleNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(
        public Appointment $newAppointment,
        public Appointment $oldAppointment
    ) {}

    public function handle(WhatsAppService $whatsApp): void
    {
        try {
            $this->newAppointment->loadMissing(['patient', 'doctor', 'relatedService']);
            $whatsApp->sendRescheduleNotice($this->newAppointment, $this->oldAppointment);
        } catch (\Throwable $e) {
            Log::error('SendRescheduleNotificationJob failed: ' . $e->getMessage(), [
                'new_appointment_id' => $this->newAppointment->id,
                'old_appointment_id' => $this->oldAppointment->id,
            ]);
            $this->fail($e);
        }
    }
}

// ── 4. Follow-Up Notification ─────────────────────────────────────────────

class SendFollowUpNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(public Appointment $appointment) {}

    public function handle(WhatsAppService $whatsApp): void
    {
        // Only send follow-up for completed appointments
        if ($this->appointment->status !== 'completed') {
            return;
        }

        try {
            $this->appointment->loadMissing(['patient', 'doctor', 'relatedService']);
            $whatsApp->sendFollowUp($this->appointment);
        } catch (\Throwable $e) {
            Log::error('SendFollowUpNotificationJob failed: ' . $e->getMessage(), [
                'appointment_id' => $this->appointment->id,
            ]);
            $this->fail($e);
        }
    }
}
