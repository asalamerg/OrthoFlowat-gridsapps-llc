<?php

namespace App\Mail;

use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Patient $patient;
    public string $activationUrl;

    public function __construct(Patient $patient, string $activationUrl)
    {
        $this->patient = $patient;
        $this->activationUrl = $activationUrl;
    }

    public function build()
    {
        return $this
            ->subject(__('mail.activation_subject', ['name' => $this->patient->name]))
            ->view('emails.patient_activation')
            ->with([
                'patient'       => $this->patient,
                'activationUrl' => $this->activationUrl,
            ]);
    }
}
