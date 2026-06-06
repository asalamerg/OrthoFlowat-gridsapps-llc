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