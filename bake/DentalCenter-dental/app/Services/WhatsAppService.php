<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\NotificationLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $from;
    protected bool   $enabled;

    public function __construct()
    {
        $this->from    = config('services.twilio.whatsapp_from', '');
        $this->enabled = !empty(config('services.twilio.sid'))
                      && !empty(config('services.twilio.token'))
                      && !empty($this->from);
    }

    // ── Public send methods ───────────────────────────────────────────────

    /**
     * Send a raw WhatsApp message to a phone number.
     * Phone must be in E.164 format: +970591234567
     */
    public function send(
        string  $phone,
        string  $message,
        ?int    $patientId      = null,
        ?int    $appointmentId  = null,
        ?string $templateName   = null
    ): bool {
        $phone = $this->normalizePhone($phone);

        if (!$this->enabled) {
            Log::info("[WhatsApp DISABLED] To: {$phone}\n{$message}");
            NotificationLog::logSend('whatsapp', $message, 'sent', $patientId, $appointmentId, $templateName, $phone);
            return true;
        }

        try {
            $client = $this->client();

            $client->messages->create(
                'whatsapp:' . $phone,
                [
                    'from' => 'whatsapp:' . $this->from,
                    'body' => $message,
                ]
            );

            NotificationLog::logSend('whatsapp', $message, 'sent', $patientId, $appointmentId, $templateName, $phone);
            return true;
        } catch (\Exception $e) {
            Log::error("[WhatsApp FAILED] To: {$phone} | Error: " . $e->getMessage());
            NotificationLog::logSend('whatsapp', $message, 'failed', $patientId, $appointmentId, $templateName, $phone);
            return false;
        }
    }

    /**
     * Send a template message by name.
     * Detects locale from patient or falls back to 'ar' (clinic default).
     */
    public function sendTemplate(
        string  $phone,
        string  $templateName,
        array   $vars,
        string  $locale         = 'ar',
        ?int    $patientId      = null,
        ?int    $appointmentId  = null
    ): bool {
        $message = $this->buildMessage($templateName, $vars, $locale);

        return $this->send($phone, $message, $patientId, $appointmentId, $templateName);
    }

    // ── Appointment-specific convenience methods ───────────────────────────

    public function sendConfirmation(Appointment $appointment): bool
    {
        $phone = $this->resolvePhone($appointment);
        if (!$phone) return false;

        $locale = $this->resolveLocale($appointment);
        $vars   = $this->appointmentVars($appointment);

        return $this->sendTemplate(
            $phone,
            'appointment_confirmation',
            $vars,
            $locale,
            $appointment->patient_id,
            $appointment->id
        );
    }

    public function sendReminder(Appointment $appointment): bool
    {
        $phone = $this->resolvePhone($appointment);
        if (!$phone) return false;

        $locale = $this->resolveLocale($appointment);
        $vars   = $this->appointmentVars($appointment);

        return $this->sendTemplate(
            $phone,
            'appointment_reminder',
            $vars,
            $locale,
            $appointment->patient_id,
            $appointment->id
        );
    }

    public function sendRescheduleNotice(Appointment $newAppt, Appointment $oldAppt): bool
    {
        $phone = $this->resolvePhone($newAppt);
        if (!$phone) return false;

        $locale = $this->resolveLocale($newAppt);
        $vars   = $this->appointmentVars($newAppt);

        return $this->sendTemplate(
            $phone,
            'reschedule_notice',
            $vars,
            $locale,
            $newAppt->patient_id,
            $newAppt->id
        );
    }

    public function sendFollowUp(Appointment $appointment): bool
    {
        $phone = $this->resolvePhone($appointment);
        if (!$phone) return false;

        $locale = $this->resolveLocale($appointment);

        return $this->sendTemplate(
            $phone,
            'follow_up',
            $this->appointmentVars($appointment),
            $locale,
            $appointment->patient_id,
            $appointment->id
        );
    }

    // ── Template builder ──────────────────────────────────────────────────

    public function buildMessage(string $templateName, array $vars, string $locale = 'ar'): string
    {
        $templates = config('whatsapp_templates');

        $template = $templates[$templateName][$locale]
                 ?? $templates[$templateName]['ar']
                 ?? $templates[$templateName]['en']
                 ?? "Message: {$templateName}";

        foreach ($vars as $key => $value) {
            $template = str_replace('{' . $key . '}', (string) $value, $template);
        }

        return $template;
    }

    // ── Private helpers ───────────────────────────────────────────────────

    private function client(): \Twilio\Rest\Client
    {
        return new \Twilio\Rest\Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    private function normalizePhone(string $phone): string
    {
        // Strip spaces and dashes
        $phone = preg_replace('/[\s\-]/', '', $phone);

        // Convert local Palestinian numbers to E.164
        if (str_starts_with($phone, '05')) {
            $phone = '+970' . substr($phone, 1);
        } elseif (str_starts_with($phone, '5') && strlen($phone) === 9) {
            $phone = '+970' . $phone;
        } elseif (!str_starts_with($phone, '+')) {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    private function resolvePhone(Appointment $appointment): ?string
    {
        return $appointment->patient?->phone
            ?? $appointment->client_phone
            ?? null;
    }

    private function resolveLocale(Appointment $appointment): string
    {
        return $appointment->patient?->preferred_language
            ?? app()->getLocale()
            ?? 'ar';
    }

    private function appointmentVars(Appointment $appointment): array
    {
        $clinicPhone = setting('phone', config('app.clinic_phone', ''));

        return [
            'name'    => $appointment->patient?->name ?? $appointment->client_name ?? 'Patient',
            'date'    => $appointment->date
                            ? $appointment->date->translatedFormat('l، j F Y')
                            : '—',
            'time'    => $appointment->start_time
                            ? Carbon::parse($appointment->start_time)->format('h:i A')
                            : '—',
            'doctor'  => $appointment->doctor?->name ?? '—',
            'service' => $appointment->relatedService?->title ?? '—',
            'ref'     => 'APT-' . str_pad($appointment->id, 6, '0', STR_PAD_LEFT),
            'phone'   => $clinicPhone,
        ];
    }
}
