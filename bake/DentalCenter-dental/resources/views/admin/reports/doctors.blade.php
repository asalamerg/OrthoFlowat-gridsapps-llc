@extends('layoutes.admin.mastar')
@section('title', __('Doctor Performance'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Doctor Performance') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Doctors') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.rpt-card { border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06); }
.period-btn { padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;border:1px solid #dee2e6;background:#fff;cursor:pointer;text-decoration:none;color:#495057;transition:all .15s; }
.period-btn.active,.period-btn:hover { background:#1a6fc4;color:#fff;border-color:#1a6fc4; }
.dr-avatar { width:38px;height:38px;border-radius:50%;background:#e8f0fe;color:#1a6fc4;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;flex-shrink:0; }
.rate-bar { height:8px;border-radius:8px;background:#e9ecef;overflow:hidden; }
.rate-fill { height:100%;border-radius:8px;transition:width .6s; }
</style>
@stop

@section('content')
<div class="container-fluid">

    @include('admin.reports._period_picker', ['current_route' => 'reports.doctors'])

    {{-- Charts row --}}
    <div class="row mb-3">
        <div class="col-lg-6 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-calendar-check text-primary mr-2"></i>{{ __('Appointments per Doctor') }}
                    </h5>
                </div>
                <div class="card-body"><div id="apptChart"></div></div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-percentage text-success mr-2"></i>{{ __('Completion Rate per Doctor') }}
                    </h5>
                </div>
                <div class="card-body"><div id="rateChart"></div></div>
            </div>
        </div>
    </div>

    {{-- Detail table --}}
    <div class="rpt-card card mb-3">
        <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
            <h5 class="mb-0 font-weight-700">
                <i class="fas fa-table text-info mr-2"></i>{{ __('Full Breakdown') }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>{{ __('Doctor') }}</th>
                            <th>{{ __('Specialty') }}</th>
                            <th class="text-center">{{ __('Total') }}</th>
                            <th class="text-center">{{ __('Completed') }}</th>
                            <th class="text-center">{{ __('No-Show') }}</th>
                            <th class="text-center">{{ __('Cancelled') }}</th>
                            <th style="width:140px">{{ __('Completion Rate') }}</th>
                            <th class="text-right">{{ __('Revenue') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctors as $doc)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center" style="gap:.6rem">
                                    <div class="dr-avatar">{{ Str::upper(Str::substr($doc->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="font-weight-600">{{ $doc->name }}</div>
                                        <div style="font-size:.72rem;color:#6e84a3">{{ $from }} – {{ $to }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $doc->specialty }}</td>
                            <td class="text-center font-weight-700">{{ $doc->total_appointments }}</td>
                            <td class="text-center text-success font-weight-600">{{ $doc->completed_appointments }}</td>
                            <td class="text-center text-danger">{{ $doc->no_show_count }}</td>
                            <td class="text-center text-warning">{{ $doc->cancelled_count }}</td>
                            <td>
                                <div class="d-flex align-items-center" style="gap:.4rem">
                                    <div class="rate-bar flex-grow-1">
                                        <div class="rate-fill bg-{{ $doc->completion_rate >= 80 ? 'success' : ($doc->completion_rate >= 60 ? 'warning' : 'danger') }}"
                                             style="width:{{ $doc->completion_rate }}%"></div>
                                    </div>
                                    <small class="font-weight-600" style="width:34px">{{ $doc->completion_rate }}%</small>
                                </div>
                            </td>
                            <td class="text-right font-weight-700 text-success">
                                {{ $doc->revenue > 0 ? '₪ ' . number_format($doc->revenue, 0) : '—' }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">{{ __('No doctors with appointments in this period') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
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
    var docs = @json($doctors->map(fn($d) => ['name' => Str::limit($d->name, 18), 'total' => $d->total_appointments, 'rate' => $d->completion_rate]));

    if (docs.length === 0) return;

    new ApexCharts(document.querySelector('#apptChart'), {
        chart:   { type:'bar', height:260, toolbar:{ show:false } },
        series:  [{ name:'{{ __("Appointments") }}', data: docs.map(function(d){ return d.total; }) }],
        xaxis:   { categories: docs.map(function(d){ return d.name; }) },
        colors:  ['#1a6fc4'],
        plotOptions: { bar: { horizontal:true, borderRadius:4 } },
        dataLabels: { enabled:true },
        grid: { borderColor:'#f0f0f0' },
    }).render();

    new ApexCharts(document.querySelector('#rateChart'), {
        chart:   { type:'bar', height:260, toolbar:{ show:false } },
        series:  [{ name:'{{ __("Completion %") }}', data: docs.map(function(d){ return d.rate; }) }],
        xaxis:   { categories: docs.map(function(d){ return d.name; }) },
        yaxis:   { max:100, labels:{ formatter: function(v){ return v + '%'; } } },
        colors:  ['#28a745'],
        plotOptions: { bar: { horizontal:true, borderRadius:4 } },
        dataLabels: { enabled:true, formatter: function(v){ return v + '%'; } },
        grid: { borderColor:'#f0f0f0' },
    }).render();
})();
</script>
@stop
