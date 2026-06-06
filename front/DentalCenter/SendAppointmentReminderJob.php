<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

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