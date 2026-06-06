@extends('layoutes.admin.mastar')
@section('title', __('Appointments Report'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Appointments Report') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Appointments') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.rpt-card   { border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06); }
.kpi-big    { font-size:2rem;font-weight:700;line-height:1; }
.kpi-sub    { font-size:.75rem;color:#6e84a3;font-weight:500;margin-top:.2rem; }
.period-btn { padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;border:1px solid #dee2e6;background:#fff;cursor:pointer;text-decoration:none;color:#495057;transition:all .15s; }
.period-btn.active,.period-btn:hover { background:#1a6fc4;color:#fff;border-color:#1a6fc4; }
.rate-ring-wrap { display:flex;flex-direction:column;align-items:center;gap:.4rem; }
.rate-ring { position:relative; }
.rate-ring svg { transform:rotate(-90deg); }
.rate-ring-label { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem; }
</style>
@stop

@section('content')
<div class="container-fluid">

    @include('admin.reports._period_picker', ['current_route' => 'reports.appointments'])

    {{-- KPI row --}}
    <div class="row mb-3">
        @php
        $kpis = [
            ['label'=>__('Total Appts'),      'value'=> number_format($total),           'color'=>'#1a6fc4','bg'=>'#e8f0fe','icon'=>'fas fa-calendar-check'],
            ['label'=>__('Completed'),        'value'=> number_format($completed),        'color'=>'#28a745','bg'=>'#d4edda','icon'=>'fas fa-check-circle'],
            ['label'=>__('Completion Rate'),  'value'=> $completionRate . '%',            'color'=>'#17a2b8','bg'=>'#d1ecf1','icon'=>'fas fa-percentage'],
            ['label'=>__('No-Show Rate'),     'value'=> $noShowRate . '%',                'color'=>'#dc3545','bg'=>'#f8d7da','icon'=>'fas fa-user-times'],
            ['label'=>__('Cancellation Rate'),'value'=> $cancellationRate . '%',          'color'=>'#fd7e14','bg'=>'#fde8d8','icon'=>'fas fa-ban'],
        ];
        @endphp
        @foreach($kpis as $k)
        <div class="col-lg col-sm-6 mb-2">
            <div class="rpt-card card h-100">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center mb-2" style="gap:.6rem">
                        <div style="width:34px;height:34px;border-radius:9px;background:{{ $k['bg'] }};color:{{ $k['color'] }};display:flex;align-items:center;justify-content:center;font-size:.9rem">
                            <i class="{{ $k['icon'] }}"></i>
                        </div>
                        <span style="font-size:.75rem;color:#6e84a3;font-weight:500">{{ $k['label'] }}</span>
                    </div>
                    <div class="kpi-big" style="color:{{ $k['color'] }}">{{ $k['value'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stacked bar chart + day-of-week --}}
    <div class="row mb-3">
        <div class="col-lg-8 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-chart-bar text-primary mr-2"></i>{{ __('Appointments by Day') }}
                    </h5>
                    <a href="{{ route('reports.export', array_merge(request()->query(), ['type' => 'appointments'])) }}"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download mr-1"></i>{{ __('CSV') }}
                    </a>
                </div>
                <div class="card-body"><div id="apptStackedChart"></div></div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-clock text-warning mr-2"></i>{{ __('Busiest Days') }}
                    </h5>
                </div>
                <div class="card-body"><div id="dowChart"></div></div>
            </div>
        </div>
    </div>

    {{-- Completion rate ring + by service table --}}
    <div class="row mb-3">
        <div class="col-lg-4 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-tachometer-alt text-success mr-2"></i>{{ __('Outcome Breakdown') }}
                    </h5>
                </div>
                <div class="card-body"><div id="outcomeChart"></div></div>
            </div>
        </div>
        <div class="col-lg-8 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-tooth text-info mr-2"></i>{{ __('Appointments by Service') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{ __('Service') }}</th>
                                    <th>{{ __('Count') }}</th>
                                    <th>{{ __('Share') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $sTotal = $byService->sum('total') ?: 1; @endphp
                                @forelse($byService as $row)
                                <tr>
                                    <td>{{ $row->relatedService?->title ?? __('Unknown') }}</td>
                                    <td class="font-weight-600">{{ $row->total }}</td>
                                    <td style="width:160px">
                                        <div class="d-flex align-items-center" style="gap:.4rem">
                                            <div class="progress flex-grow-1" style="height:5px;border-radius:5px">
                                                <div class="progress-bar bg-primary"
                                                     style="width:{{ round(($row->total/$sTotal)*100) }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ round(($row->total/$sTotal)*100) }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">{{ __('No data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@stop

@section('scripts')
<script src="{{ asset('assets/vendors/js/charts/apexcharts.min.js') }}"></script>
<script>
(function(){
    'use strict';
    var days = @json($chartDays);

    // Stacked bar
    new ApexCharts(document.querySelector('#apptStackedChart'), {
        chart:   { type:'bar', height:260, stacked:true, toolbar:{ show:false } },
        series:  [
            { name: '{{ __("Completed") }}',  data: days.map(function(d){ return d.completed; }) },
            { name: '{{ __("No Show") }}',    data: days.map(function(d){ return d.no_show; }) },
            { name: '{{ __("Cancelled") }}',  data: days.map(function(d){ return d.cancelled; }) },
            { name: '{{ __("Other") }}',      data: days.map(function(d){ return Math.max(0, d.total - d.completed - d.no_show - d.cancelled); }) },
        ],
        xaxis:   { categories: days.map(function(d){ return d.label; }), labels:{ rotate:-35, style:{ fontSize:'10px' } } },
        colors:  ['#28a745','#dc3545','#fd7e14','#adb5bd'],
        legend:  { position:'top' },
        dataLabels: { enabled:false },
        grid:    { borderColor:'#f0f0f0' },
        plotOptions: { bar: { columnWidth: '70%' } },
    }).render();

    // Day-of-week bar
    new ApexCharts(document.querySelector('#dowChart'), {
        chart:   { type:'bar', height:220, toolbar:{ show:false } },
        series:  [{ name: '{{ __("Appointments") }}', data: @json($dowData) }],
        xaxis:   { categories: @json($dowLabels) },
        colors:  ['#1a6fc4'],
        dataLabels: { enabled:false },
        plotOptions: { bar: { borderRadius:4, columnWidth:'50%' } },
        grid:    { borderColor:'#f0f0f0' },
    }).render();

    // Outcome donut
    new ApexCharts(document.querySelector('#outcomeChart'), {
        chart:   { type:'donut', height:240, toolbar:{ show:false } },
        series:  [{{ $completed }}, {{ $noShows }}, {{ $cancelled }}, {{ max(0, $total - $completed - $noShows - $cancelled) }}],
        labels:  ['{{ __("Completed") }}','{{ __("No Show") }}','{{ __("Cancelled") }}','{{ __("Pending/Conf.") }}'],
        colors:  ['#28a745','#dc3545','#fd7e14','#1a6fc4'],
        legend:  { position:'bottom' },
        plotOptions: { pie: { donut: { size:'60%' } } },
        dataLabels: { enabled:false },
    }).render();
})();
</script>
@stop
