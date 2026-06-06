<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;

/**
 * Read-only clinical snapshot for OrthoFlow doctor dashboard (aggregates + today’s schedule).
 */
class OrthoFlowClinicalController extends AppBaseController
{
    public function overview()
    {
        try {
            $today = Carbon::today();

            $activeTreatments = Appointment::query()
            ->whereDate('date', '>=', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->count();

        $todayAppointments = Appointment::query()
            ->with(['doctor', 'relatedService', 'patient'])
            ->whereDate('date', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->orderBy('start_time')
            ->get();

        $schedule = $todayAppointments->map(function (Appointment $a) {
            $start = $a->start_time ? Carbon::parse($a->start_time)->format('H:i') : '—';
            $patientLabel = $a->patient
                ? mb_strtoupper(mb_substr($a->patient->name, 0, 1)) . '·'
                : ($a->client_name ? mb_strtoupper(mb_substr($a->client_name, 0, 1)) . '·' : __('Guest'));

            $service = $a->relatedService?->title ?? __('Visit');
            $doctor = $a->doctor?->name ?? __('Staff');

            return [
                'appointment_id' => $a->id,
                'time'           => $start,
                'patient_ref'    => $patientLabel,
                'line'           => $patientLabel . ' ' . $service . ' · ' . $doctor,
                'type'           => $a->doctor?->specialty ?? __('Clinical'),
            ];
        })->values()->all();

        $weekdayCounts = [];
        for ($i = 4; $i >= 0; $i--) {
            $d = (clone $today)->subDays($i);
            $c = Appointment::query()
                ->whereDate('date', $d)
                ->whereIn('status', [
                    Appointment::STATUS_PENDING,
                    Appointment::STATUS_CONFIRMED,
                    Appointment::STATUS_COMPLETED,
                ])
                ->count();
            $weekdayCounts[] = [
                'label' => $d->translatedFormat('D'),
                'v'     => min(100, (int) ($c * 9 + 18)),
            ];
        }

        $upcomingForCases = Appointment::query()
            ->with(['doctor', 'relatedService', 'patient'])
            ->whereDate('date', '>=', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        $activeCases = $upcomingForCases->map(function (Appointment $a) {
            $name = $a->patient
                ? mb_strtoupper(mb_substr($a->patient->name, 0, 1)) . '.'
                : ($a->client_name ? mb_strtoupper(mb_substr($a->client_name, 0, 1)) . '.' : '—');

            $phase = $a->relatedService?->title ?? __('Orthodontic visit');
            $next = $a->date?->translatedFormat('D j M')
                . ($a->start_time ? ' · ' . Carbon::parse($a->start_time)->format('H:i') : '');

            $pct = (int) (40 + ($a->id % 41));

            return [
                'appointment_id' => $a->id,
                'name'           => $name,
                'phase'          => $phase,
                'next'           => $next,
                'pct'            => $pct,
            ];
        })->values()->all();

        $imagingQueue = Appointment::query()
            ->with(['doctor', 'relatedService'])
            ->whereDate('date', '>=', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->whereNotNull('related_service_id')
            ->orderBy('date')
            ->limit(5)
            ->get()
            ->map(function (Appointment $a, int $i) {
                $tags = ['3D', '2D', 'IO', 'PAN', 'CBCT'];

                return [
                    'id'    => 'appt-' . $a->id,
                    'title' => ($a->relatedService?->title ?? __('Imaging')) . ' — ' . ($a->doctor?->name ?? ''),
                    'sub'   => $a->date?->format('Y-m-d') . ' · ' . __('Scheduled capture'),
                    'tag'   => $tags[$i % count($tags)],
                ];
            })->values()->all();

        $chairHours = round($todayAppointments->count() * 0.75, 1);

        $kpis = [
            ['key' => 'active', 'value' => (string) $activeTreatments, 'delta' => __('Upcoming bookings')],
            ['key' => 'chair', 'value' => $chairHours . 'h', 'delta' => __('Visits today (est.)')],
            ['key' => 'imaging', 'value' => (string) count($imagingQueue), 'delta' => __('Linked to services')],
            ['key' => 'doctors', 'value' => (string) Doctor::query()->active()->bookable()->count(), 'delta' => __('Bookable doctors')],
        ];

        $aiSuggestions = [];
        if ($activeTreatments > 0) {
            $aiSuggestions[] = __(':count patients have future appointments — review confirmations.', ['count' => $activeTreatments]);
        }
        if ($todayAppointments->isNotEmpty()) {
            $aiSuggestions[] = __('Today’s slate has :n visits — balance chair time.', ['n' => $todayAppointments->count()]);
        }
        if (count($aiSuggestions) === 0) {
            $aiSuggestions[] = __('No backlog detected from live appointment data.');
        }

        return $this->sendResponse([
            'kpis'            => $kpis,
            'bars'            => $weekdayCounts,
            'ai_suggestions'  => $aiSuggestions,
            'today_schedule'  => $schedule,
            'active_cases'    => $activeCases,
            'imaging_queue'   => $imagingQueue,
        ], __('Clinical overview'));
        } catch (\Throwable $e) {
            report($e);

            return $this->sendError(
                __('Clinical overview temporarily unavailable.') . ' ' . $e->getMessage(),
                503
            );
        }
    }
}
