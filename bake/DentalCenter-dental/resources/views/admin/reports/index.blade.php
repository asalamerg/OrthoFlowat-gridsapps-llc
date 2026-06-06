@extends('layoutes.admin.mastar')
@section('title', __('Reports'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Reports & Analytics') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Reports') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.rpt-card { border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: box-shadow .2s, transform .2s; text-decoration: none; display: block; color: inherit; }
.rpt-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.12); transform: translateY(-2px); text-decoration: none; color: inherit; }
.kpi-card { border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
.kpi-val { font-size: 2rem; font-weight: 700; line-height: 1; margin-bottom: .25rem; }
.kpi-lbl { font-size: .8rem; color: #6e84a3; font-weight: 500; }
.kpi-chg { font-size: .78rem; font-weight: 600; }
.chg-up { color: #28a745; } .chg-dn { color: #dc3545; } .chg-flat { color: #6c757d; }
.period-btn { padding: 5px 14px; border-radius: 20px; font-size: .78rem; font-weight: 600; border: 1px solid #dee2e6; background: #fff; cursor: pointer; text-decoration: none; color: #495057; transition: all .15s; }
.period-btn.active, .period-btn:hover { background: #1a6fc4; color: #fff; border-color: #1a6fc4; }
.rpt-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
</style>
@stop

@section('content')
<div class="container-fluid">

    {{-- Period picker --}}
    <div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
        <div class="card-body py-2">
            <div class="d-flex align-items-center flex-wrap" style="gap:.4rem">
                <span class="text-muted small mr-2 font-weight-500">{{ __('Period:') }}</span>
                @foreach([
                    '7d'         => __('Last 7 days'),
                    '30d'        => __('Last 30 days'),
                    '90d'        => __('Last 90 days'),
                    'month'      => __('This month'),
                    'lastmonth'  => __('Last month'),
                    'quarter'    => __('This quarter'),
                    'year'       => __('This year'),
                ] as $key => $label)
                <a href="{{ route('reports.index', ['period' => $key]) }}"
                   class="period-btn {{ $period === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
                @endforeach
                <form method="GET" action="{{ route('reports.index') }}"
                      class="d-flex align-items-center ml-auto" style="gap:.4rem">
                    <input type="hidden" name="period" value="custom">
                    <input type="date" name="from" value="{{ $from }}"
                           class="form-control form-control-sm" style="width:130px">
                    <span class="text-muted">—</span>
                    <input type="date" name="to" value="{{ $to }}"
                           class="form-control form-control-sm" style="width:130px">
                    <button class="btn btn-sm btn-primary">{{ __('Go') }}</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Summary KPI cards --}}
    <div class="row mb-3">
        @php
        $kpis = [
            ['key' => 'appointments', 'label' => __('Appointments'),  'icon' => 'fas fa-calendar-check', 'color' => '#1a6fc4', 'bg' => '#e8f0fe', 'prefix' => '', 'route' => 'reports.appointments'],
            ['key' => 'revenue',      'label' => __('Revenue (₪)'),   'icon' => 'fas fa-coins',          'color' => '#28a745', 'bg' => '#d4edda', 'prefix' => '₪', 'route' => 'reports.revenue'],
            ['key' => 'new_leads',    'label' => __('New Leads'),     'icon' => 'fas fa-user-plus',      'color' => '#fd7e14', 'bg' => '#fde8d8', 'prefix' => '', 'route' => 'reports.leads'],
            ['key' => 'new_patients', 'label' => __('New Patients'),  'icon' => 'fas fa-user-check',     'color' => '#6f42c1', 'bg' => '#e9e3f8', 'prefix' => '', 'route' => 'reports.patients'],
        ];
        @endphp
        @foreach($kpis as $kpi)
        <div class="col-lg-3 col-sm-6 mb-3">
            <a href="{{ route($kpi['route'], ['period' => $period]) }}" class="rpt-card">
                <div class="kpi-card card">
                    <div class="card-body d-flex align-items-center" style="gap:1rem">
                        <div class="rpt-icon" style="background:{{ $kpi['bg'] }};color:{{ $kpi['color'] }}">
                            <i class="{{ $kpi['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="kpi-val" style="color:{{ $kpi['color'] }}">
                                {{ $kpi['prefix'] }}{{ number_format($summary[$kpi['key']]['value'], $kpi['prefix'] === '₪' ? 0 : 0) }}
                            </div>
                            <div class="kpi-lbl">{{ $kpi['label'] }}</div>
                        </div>
                        @php $chg = $summary[$kpi['key']]['change']; @endphp
                        <div class="text-right">
                            <div class="kpi-chg {{ $chg > 0 ? 'chg-up' : ($chg < 0 ? 'chg-dn' : 'chg-flat') }}">
                                {{ $chg > 0 ? '▲' : ($chg < 0 ? '▼' : '—') }} {{ abs($chg) }}%
                            </div>
                            <div style="font-size:.7rem;color:#adb5bd">vs prev period</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    {{-- Report navigation cards --}}
    <div class="row">
        @php
        $reports = [
            [
                'title'  => __('Revenue Report'),
                'desc'   => __('Payments, invoices, outstanding balances by day/month and payment method.'),
                'icon'   => 'fas fa-chart-line',
                'color'  => '#28a745',
                'bg'     => '#d4edda',
                'route'  => 'reports.revenue',
                'export' => 'revenue',
            ],
            [
                'title'  => __('Appointments Report'),
                'desc'   => __('Completion rate, no-shows, busy hours, and trends by day of week.'),
                'icon'   => 'fas fa-calendar-alt',
                'color'  => '#1a6fc4',
                'bg'     => '#e8f0fe',
                'route'  => 'reports.appointments',
                'export' => 'appointments',
            ],
            [
                'title'  => __('Doctor Performance'),
                'desc'   => __('Appointments, completion rate, and revenue per doctor side-by-side.'),
                'icon'   => 'fas fa-user-md',
                'color'  => '#fd7e14',
                'bg'     => '#fde8d8',
                'route'  => 'reports.doctors',
                'export' => null,
            ],
            [
                'title'  => __('Lead Conversion'),
                'desc'   => __('Full funnel from new lead → contacted → booked → converted.'),
                'icon'   => 'fas fa-filter',
                'color'  => '#e83e8c',
                'bg'     => '#fce4f3',
                'route'  => 'reports.leads',
                'export' => 'leads',
            ],
            [
                'title'  => __('Patient Retention'),
                'desc'   => __('New vs returning patients, growth over time, visit frequency.'),
                'icon'   => 'fas fa-heart',
                'color'  => '#6f42c1',
                'bg'     => '#e9e3f8',
                'route'  => 'reports.patients',
                'export' => null,
            ],
        ];
        @endphp

        @foreach($reports as $r)
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3" style="gap:1rem">
                        <div class="rpt-icon" style="background:{{ $r['bg'] }};color:{{ $r['color'] }}">
                            <i class="{{ $r['icon'] }}"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 font-weight-700">{{ $r['title'] }}</h5>
                            <p class="text-muted small mb-0">{{ $r['desc'] }}</p>
                        </div>
                    </div>
                    <div class="d-flex" style="gap:.5rem">
                        <a href="{{ route($r['route'], ['period' => $period, 'from' => $from, 'to' => $to]) }}"
                           class="btn btn-sm btn-primary flex-grow-1">
                            <i class="fas fa-chart-bar mr-1"></i> {{ __('View Report') }}
                        </a>
                        @if($r['export'])
                        <a href="{{ route('reports.export', ['type' => $r['export'], 'period' => $period, 'from' => $from, 'to' => $to]) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-download"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@stop
