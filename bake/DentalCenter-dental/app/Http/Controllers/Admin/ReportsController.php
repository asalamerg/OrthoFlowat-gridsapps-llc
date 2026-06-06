<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DentalInvoice;
use App\Models\DentalPayment;
use App\Models\Doctor;
use App\Models\Lead;
use App\Models\Patient;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_reports');
    }

    // ── Report index (landing page with summary cards) ────────────────────
    public function index(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        $summary = $this->buildSummary($from, $to);

        return view('admin.reports.index', compact(
            'summary', 'from', 'to', 'period'
        ));
    }

    // ── Revenue Report ────────────────────────────────────────────────────
    public function revenue(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        // Daily revenue for the period
        $dailyRevenue = DentalPayment::whereBetween('payment_date', [$from, $to])
            ->select(
                DB::raw('DATE(payment_date) as day'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as payments'),
                'method'
            )
            ->groupBy('day', 'method')
            ->orderBy('day')
            ->get();

        // Group into chart-friendly format
        $days        = collect();
        $byDay       = $dailyRevenue->groupBy('day');
        $current     = Carbon::parse($from);
        $end         = Carbon::parse($to);

        while ($current->lte($end)) {
            $dateStr    = $current->toDateString();
            $dayPayments = $byDay->get($dateStr, collect());
            $days->push([
                'date'  => $dateStr,
                'label' => $current->format($period === 'year' ? 'M Y' : 'd M'),
                'total' => round($dayPayments->sum('total'), 2),
            ]);
            $current->addDay();
        }

        // If period is long — group by week or month
        if ($days->count() > 60) {
            $days = $days->groupBy(fn($d) => Carbon::parse($d['date'])->format('Y-m'))
                ->map(fn($group, $key) => [
                    'date'  => $key . '-01',
                    'label' => Carbon::parse($key . '-01')->format('M Y'),
                    'total' => round($group->sum('total'), 2),
                ])->values();
        } elseif ($days->count() > 14) {
            $days = $days->groupBy(fn($d) => Carbon::parse($d['date'])->format('Y-W'))
                ->map(fn($group, $key) => [
                    'date'  => Carbon::parse($group->first()['date'])->format('Y-m-d'),
                    'label' => 'W' . Carbon::parse($group->first()['date'])->weekOfYear,
                    'total' => round($group->sum('total'), 2),
                ])->values();
        }

        // Revenue by payment method
        $byMethod = DentalPayment::whereBetween('payment_date', [$from, $to])
            ->select('method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        // Revenue by service
        $byService = DB::table('dental_invoice_items as ii')
            ->join('dental_invoices as inv', 'inv.id', '=', 'ii.dental_invoice_id')
            ->join('dental_payments as p', 'p.dental_invoice_id', '=', 'inv.id')
            ->whereBetween('p.payment_date', [$from, $to])
            ->select('ii.description', DB::raw('SUM(ii.total) as revenue'), DB::raw('SUM(ii.quantity) as qty'))
            ->groupBy('ii.description')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // Top-level KPIs
        $totalRevenue    = round(DentalPayment::whereBetween('payment_date', [$from, $to])->sum('amount'), 2);
        $totalInvoiced   = round(DentalInvoice::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->sum('total'), 2);
        $outstanding     = round(DentalInvoice::unpaid()->sum(DB::raw('total - paid_amount')), 2);
        $invoiceCount    = DentalInvoice::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->count();
        $avgInvoice      = $invoiceCount > 0 ? round($totalInvoiced / $invoiceCount, 2) : 0;

        return view('admin.reports.revenue', compact(
            'from', 'to', 'period',
            'days', 'byMethod', 'byService',
            'totalRevenue', 'totalInvoiced', 'outstanding',
            'invoiceCount', 'avgInvoice'
        ));
    }

    // ── Appointments Report ───────────────────────────────────────────────
    public function appointments(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        // Daily appointment counts by status
        $daily = Appointment::whereBetween('date', [$from, $to])
            ->select(
                'date',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status="completed"  THEN 1 ELSE 0 END) as completed'),
                DB::raw('SUM(CASE WHEN status="cancelled"  THEN 1 ELSE 0 END) as cancelled'),
                DB::raw('SUM(CASE WHEN status="no_show"    THEN 1 ELSE 0 END) as no_show'),
                DB::raw('SUM(CASE WHEN status="pending"    THEN 1 ELSE 0 END) as pending'),
                DB::raw('SUM(CASE WHEN status="confirmed"  THEN 1 ELSE 0 END) as confirmed')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Build chart series covering every day
        $chartDays = collect();
        $cur = Carbon::parse($from);
        while ($cur->lte(Carbon::parse($to))) {
            $ds  = $cur->toDateString();
            $row = $daily->get($ds);
            $chartDays->push([
                'label'     => $cur->format('d M'),
                'total'     => $row ? (int)$row->total     : 0,
                'completed' => $row ? (int)$row->completed : 0,
                'cancelled' => $row ? (int)$row->cancelled : 0,
                'no_show'   => $row ? (int)$row->no_show   : 0,
            ]);
            $cur->addDay();
        }

        // KPIs
        $total        = Appointment::whereBetween('date', [$from, $to])->count();
        $completed    = Appointment::whereBetween('date', [$from, $to])->where('status', 'completed')->count();
        $noShows      = Appointment::whereBetween('date', [$from, $to])->where('status', 'no_show')->count();
        $cancelled    = Appointment::whereBetween('date', [$from, $to])->where('status', 'cancelled')->count();
        $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        $noShowRate     = $total > 0 ? round(($noShows   / $total) * 100, 1) : 0;
        $cancellationRate = $total > 0 ? round(($cancelled / $total) * 100, 1) : 0;

        // Busiest days of week
        $byDayOfWeek = Appointment::whereBetween('date', [$from, $to])
            ->select(DB::raw('DAYOFWEEK(date) as dow'), DB::raw('COUNT(*) as total'))
            ->groupBy('dow')
            ->orderBy('dow')
            ->pluck('total', 'dow');

        $dowLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $dowData   = collect(range(1, 7))->map(fn($d) => (int)($byDayOfWeek->get($d, 0)))->values();

        // Busiest hours
        $byHour = Appointment::whereBetween('date', [$from, $to])
            ->select(DB::raw('HOUR(start_time) as hour'), DB::raw('COUNT(*) as total'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('total', 'hour');

        // By service type
        $byService = Appointment::with('relatedService')
            ->whereBetween('date', [$from, $to])
            ->whereNotNull('related_service_id')
            ->select('related_service_id', DB::raw('COUNT(*) as total'))
            ->groupBy('related_service_id')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return view('admin.reports.appointments', compact(
            'from', 'to', 'period',
            'chartDays', 'total', 'completed', 'noShows', 'cancelled',
            'completionRate', 'noShowRate', 'cancellationRate',
            'dowLabels', 'dowData', 'byHour', 'byService'
        ));
    }

    // ── Doctor Performance Report ─────────────────────────────────────────
    public function doctors(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        $doctors = Doctor::where('status', true)
            ->withCount([
                'appointments as total_appointments' => fn($q) =>
                    $q->whereBetween('date', [$from, $to]),
                'appointments as completed_appointments' => fn($q) =>
                    $q->whereBetween('date', [$from, $to])->where('status', 'completed'),
                'appointments as no_show_count' => fn($q) =>
                    $q->whereBetween('date', [$from, $to])->where('status', 'no_show'),
                'appointments as cancelled_count' => fn($q) =>
                    $q->whereBetween('date', [$from, $to])->where('status', 'cancelled'),
            ])
            ->get()
            ->map(function ($doctor) {
                $total = $doctor->total_appointments ?: 1;
                $doctor->completion_rate = round(($doctor->completed_appointments / $total) * 100, 1);
                $doctor->no_show_rate    = round(($doctor->no_show_count / $total) * 100, 1);

                // Revenue per doctor via appointments → invoices
                $doctor->revenue = round(
                    DentalPayment::whereHas('dentalInvoice.appointment', fn($q) =>
                        $q->where('doctor_id', $doctor->id)
                          ->whereBetween('date', [$this->from ?? $from, $this->to ?? $to])
                    )->sum('amount'),
                    2
                );

                return $doctor;
            })
            ->sortByDesc('total_appointments')
            ->values();

        return view('admin.reports.doctors', compact(
            'from', 'to', 'period', 'doctors'
        ));
    }

    // ── Leads & Conversion Report ─────────────────────────────────────────
    public function leads(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        // Funnel stages
        $totalLeads    = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->count();
        $contacted     = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                             ->whereIn('status', ['contacted', 'interested', 'consultation_booked', 'converted'])->count();
        $interested    = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                             ->whereIn('status', ['interested', 'consultation_booked', 'converted'])->count();
        $booked        = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                             ->whereIn('status', ['consultation_booked', 'converted'])->count();
        $converted     = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                             ->where('status', 'converted')->count();

        $conversionRate = $totalLeads > 0 ? round(($converted / $totalLeads) * 100, 1) : 0;

        // By source
        $bySource = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->select('source', DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status="converted" THEN 1 ELSE 0 END) as converted'))
            ->groupBy('source')
            ->orderByDesc('total')
            ->get();

        // By status (current pipeline)
        $byStatus = Lead::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        // Daily new leads
        $dailyLeads = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $chartLeadDays = collect();
        $cur = Carbon::parse($from);
        while ($cur->lte(Carbon::parse($to))) {
            $ds = $cur->toDateString();
            $chartLeadDays->push(['label' => $cur->format('d M'), 'total' => (int)($dailyLeads->get($ds, 0))]);
            $cur->addDay();
        }

        return view('admin.reports.leads', compact(
            'from', 'to', 'period',
            'totalLeads', 'contacted', 'interested', 'booked', 'converted',
            'conversionRate', 'bySource', 'byStatus', 'chartLeadDays'
        ));
    }

    // ── Patient Retention Report ──────────────────────────────────────────
    public function patients(Request $request)
    {
        [$from, $to, $period] = $this->dateRange($request);

        // New vs returning patients
        $newPatients = Patient::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->count();

        $returningPatients = Appointment::whereBetween('date', [$from, $to])
            ->where('status', 'completed')
            ->select('patient_id')
            ->distinct()
            ->pluck('patient_id')
            ->filter(fn($id) => Appointment::where('patient_id', $id)
                ->where('status', 'completed')
                ->where('date', '<', $from)
                ->exists()
            )->count();

        $activePatients = Appointment::whereBetween('date', [$from, $to])
            ->whereIn('status', ['completed', 'confirmed', 'pending'])
            ->distinct('patient_id')
            ->count('patient_id');

        // Patient growth over time
        $monthlyGrowth = Patient::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('COUNT(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Top patients by appointment count
        $topPatients = Patient::withCount([
            'appointments as appt_count' => fn($q) => $q->whereBetween('date', [$from, $to])
        ])
            ->having('appt_count', '>', 0)
            ->orderByDesc('appt_count')
            ->limit(10)
            ->get();

        // Patients by appointment frequency bucket
        $frequencyBuckets = DB::table('appointments')
            ->whereBetween('date', [$from, $to])
            ->whereIn('status', ['completed', 'confirmed', 'pending'])
            ->select('patient_id', DB::raw('COUNT(*) as visits'))
            ->groupBy('patient_id')
            ->get()
            ->groupBy(fn($r) => match (true) {
                $r->visits === 1 => '1 visit',
                $r->visits <= 3  => '2-3 visits',
                $r->visits <= 6  => '4-6 visits',
                default          => '7+ visits',
            })
            ->map->count();

        return view('admin.reports.patients', compact(
            'from', 'to', 'period',
            'newPatients', 'returningPatients', 'activePatients',
            'monthlyGrowth', 'topPatients', 'frequencyBuckets'
        ));
    }

    // ── CSV Export ────────────────────────────────────────────────────────
    public function export(Request $request, string $type)
    {
        [$from, $to] = $this->dateRange($request);

        $data     = $this->getExportData($type, $from, $to);
        $filename = "{$type}_report_{$from}_to_{$to}.csv";

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            if (!empty($data)) {
                fputcsv($file, array_keys((array)$data[0]));
                foreach ($data as $row) {
                    fputcsv($file, (array)$row);
                }
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    private function dateRange(Request $request): array
    {
        $period = $request->get('period', '30d');

        [$from, $to] = match ($period) {
            '7d'      => [now()->subDays(6)->toDateString(),          now()->toDateString()],
            '30d'     => [now()->subDays(29)->toDateString(),         now()->toDateString()],
            '90d'     => [now()->subDays(89)->toDateString(),         now()->toDateString()],
            'month'   => [now()->startOfMonth()->toDateString(),      now()->endOfMonth()->toDateString()],
            'lastmonth' => [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()],
            'quarter' => [now()->startOfQuarter()->toDateString(),    now()->endOfQuarter()->toDateString()],
            'year'    => [now()->startOfYear()->toDateString(),       now()->endOfYear()->toDateString()],
            'custom'  => [$request->get('from', now()->subDays(29)->toDateString()),
                          $request->get('to',   now()->toDateString())],
            default   => [now()->subDays(29)->toDateString(),         now()->toDateString()],
        };

        // Store for use in sub-methods
        $this->from = $from;
        $this->to   = $to;

        return [$from, $to, $period];
    }

    private function buildSummary(string $from, string $to): array
    {
        $prevFrom = Carbon::parse($from)->subDays(
            Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1
        )->toDateString();
        $prevTo = Carbon::parse($from)->subDay()->toDateString();

        $curr = fn($model, $field = null) => $field
            ? $model::whereBetween($field, [$from . ' 00:00:00', $to . ' 23:59:59'])
            : $model::whereBetween('date', [$from, $to]);

        $prevAppts   = Appointment::whereBetween('date', [$prevFrom, $prevTo])->count();
        $currAppts   = Appointment::whereBetween('date', [$from, $to])->count();
        $prevRevenue = DentalPayment::whereBetween('payment_date', [$prevFrom, $prevTo])->sum('amount');
        $currRevenue = DentalPayment::whereBetween('payment_date', [$from, $to])->sum('amount');
        $prevLeads   = Lead::whereBetween('created_at', [$prevFrom . ' 00:00:00', $prevTo . ' 23:59:59'])->count();
        $currLeads   = Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->count();
        $prevPatients = Patient::whereBetween('created_at', [$prevFrom . ' 00:00:00', $prevTo . ' 23:59:59'])->count();
        $currPatients = Patient::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->count();

        $pct = fn($curr, $prev) => $prev > 0 ? round((($curr - $prev) / $prev) * 100, 1) : ($curr > 0 ? 100 : 0);

        return [
            'appointments' => ['value' => $currAppts,         'change' => $pct($currAppts, $prevAppts)],
            'revenue'      => ['value' => round($currRevenue, 2), 'change' => $pct($currRevenue, $prevRevenue)],
            'new_leads'    => ['value' => $currLeads,         'change' => $pct($currLeads, $prevLeads)],
            'new_patients' => ['value' => $currPatients,      'change' => $pct($currPatients, $prevPatients)],
        ];
    }

    private function getExportData(string $type, string $from, string $to): array
    {
        return match ($type) {
            'revenue' => DentalPayment::with('dentalInvoice.patient')
                ->whereBetween('payment_date', [$from, $to])
                ->get()
                ->map(fn($p) => [
                    'Date'           => $p->payment_date,
                    'Patient'        => $p->dentalInvoice?->patient?->name,
                    'Invoice'        => $p->dentalInvoice?->invoice_number,
                    'Amount'         => $p->amount,
                    'Method'         => $p->method,
                    'Reference'      => $p->reference,
                ])->toArray(),

            'appointments' => Appointment::with(['patient', 'doctor', 'relatedService'])
                ->whereBetween('date', [$from, $to])
                ->get()
                ->map(fn($a) => [
                    'Date'     => $a->date,
                    'Time'     => $a->start_time,
                    'Patient'  => $a->patient?->name,
                    'Phone'    => $a->patient?->phone,
                    'Doctor'   => $a->doctor?->name,
                    'Service'  => $a->relatedService?->title,
                    'Status'   => $a->status,
                ])->toArray(),

            'leads' => Lead::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->get()
                ->map(fn($l) => [
                    'Date'    => $l->created_at->toDateString(),
                    'Name'    => $l->name,
                    'Phone'   => $l->phone,
                    'Source'  => $l->source,
                    'Status'  => $l->status,
                    'Service' => $l->service_interest,
                ])->toArray(),

            default => [],
        };
    }
}
