<?php

namespace App\Http\Controllers\Admin\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\NotificationLog;
use App\Models\Patient;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use RealRashid\SweetAlert\Facades\Alert;

class WhatsAppController extends Controller
{
    protected WhatsAppService $whatsApp;

    public function __construct(WhatsAppService $whatsApp)
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_notify|create_notify');
        $this->whatsApp = $whatsApp;
    }

    // ── Send log viewer ───────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = NotificationLog::with(['patient', 'appointment'])
            ->where('channel', 'whatsapp')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('template')) {
            $query->where('template_name', $request->template);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('phone_number', 'like', "%{$s}%")
                  ->orWhereHas('patient', fn($p) => $p->where('name', 'like', "%{$s}%"))
            );
        }

        $logs = $query->paginate(30)->withQueryString();

        $stats = [
            'total_today'  => NotificationLog::where('channel', 'whatsapp')
                ->whereDate('created_at', today())->count(),
            'sent_today'   => NotificationLog::where('channel', 'whatsapp')
                ->where('status', 'sent')->whereDate('created_at', today())->count(),
            'failed_today' => NotificationLog::where('channel', 'whatsapp')
                ->where('status', 'failed')->whereDate('created_at', today())->count(),
            'total_all'    => NotificationLog::where('channel', 'whatsapp')->count(),
        ];

        return view('admin.whatsapp.index', compact('logs', 'stats'));
    }

    // ── Manual send form ──────────────────────────────────────────────────

    public function compose()
    {
        $patients  = Patient::active()->orderBy('name')->get();
        $templates = array_keys(config('whatsapp_templates', []));

        return view('admin.whatsapp.compose', compact('patients', 'templates'));
    }

    // ── Send manual message ───────────────────────────────────────────────

    public function send(Request $request): RedirectResponse
    {
        $request->validate([
            'phone'   => 'required|string|max:30',
            'message' => 'required|string|max:2000',
        ]);

        $sent = $this->whatsApp->send(
            phone:         $request->phone,
            message:       $request->message,
            patientId:     $request->patient_id,
            templateName:  'manual_admin'
        );

        if ($sent) {
            Alert::success(__('WhatsApp'), __('Message sent successfully.'));
        } else {
            Alert::error(__('WhatsApp'), __('Message failed to send. Check logs.'));
        }

        return redirect()->back();
    }

    // ── Send template to a patient ────────────────────────────────────────

    public function sendTemplate(Request $request): RedirectResponse
    {
        $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'template_name'  => 'required|string',
            'appointment_id' => 'nullable|exists:appointments,id',
        ]);

        $patient     = Patient::findOrFail($request->patient_id);
        $appointment = $request->appointment_id
            ? Appointment::with(['patient', 'doctor', 'relatedService'])->find($request->appointment_id)
            : null;

        if (!$patient->phone) {
            Alert::error(__('WhatsApp'), __('Patient has no phone number.'));
            return redirect()->back();
        }

        $locale = $patient->preferred_language ?? 'ar';

        if ($appointment) {
            $sent = match ($request->template_name) {
                'appointment_confirmation' => $this->whatsApp->sendConfirmation($appointment),
                'appointment_reminder'     => $this->whatsApp->sendReminder($appointment),
                'follow_up'                => $this->whatsApp->sendFollowUp($appointment),
                default                    => false,
            };
        } else {
            $sent = $this->whatsApp->sendTemplate(
                phone:        $patient->phone,
                templateName: $request->template_name,
                vars:         ['name' => $patient->name, 'phone' => setting('phone', '')],
                locale:       $locale,
                patientId:    $patient->id
            );
        }

        if ($sent) {
            Alert::success(__('WhatsApp'), __('Template sent successfully.'));
        } else {
            Alert::error(__('WhatsApp'), __('Failed to send. Check WhatsApp logs.'));
        }

        return redirect()->back();
    }

    // ── Resend a failed message ───────────────────────────────────────────

    public function resend(int $logId): RedirectResponse
    {
        $log = NotificationLog::findOrFail($logId);

        if ($log->channel !== 'whatsapp' || !$log->phone_number) {
            Alert::error(__('WhatsApp'), __('Cannot resend this log entry.'));
            return redirect()->back();
        }

        $sent = $this->whatsApp->send(
            phone:         $log->phone_number,
            message:       $log->message,
            patientId:     $log->patient_id,
            appointmentId: $log->appointment_id,
            templateName:  $log->template_name . '_resend'
        );

        if ($sent) {
            Alert::success(__('WhatsApp'), __('Message resent successfully.'));
        } else {
            Alert::error(__('WhatsApp'), __('Resend failed. Check Twilio credentials.'));
        }

        return redirect()->back();
    }
}
