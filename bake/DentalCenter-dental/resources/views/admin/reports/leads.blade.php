@extends('layoutes.admin.mastar')
@section('title', __('Lead Conversion Report'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Lead Conversion Funnel') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Leads') }}</li>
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
.funnel-step { border-radius:12px;padding:18px 20px;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between; }
.funnel-step .label { font-weight:600;font-size:.9rem; }
.funnel-step .count { font-weight:700;font-size:1.8rem;line-height:1; }
.funnel-step .pct   { font-size:.8rem;opacity:.75; }
.funnel-arrow { text-align:center;color:#adb5bd;font-size:1.1rem;margin:2px 0; }
</style>
@stop

@section('content')
<div class="container-fluid">

    @include('admin.reports._period_picker', ['current_route' => 'reports.leads'])

    <div class="row mb-3">
        {{-- Funnel visualisation --}}
        <div class="col-lg-5 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-filter text-danger mr-2"></i>{{ __('Conversion Funnel') }}
                    </h5>
                    <span class="badge badge-pill badge-success" style="font-size:.8rem">
                        {{ $conversionRate }}% {{ __('converted') }}
                    </span>
                </div>
                <div class="card-body">
                    @php
                    $steps = [
                        ['label'=>__('New Leads'),            'count'=> $totalLeads, 'bg'=>'#e8f0fe','color'=>'#1a6fc4'],
                        ['label'=>__('Contacted'),            'count'=> $contacted,  'bg'=>'#fde8d8','color'=>'#fd7e14'],
                        ['label'=>__('Interested'),           'count'=> $interested, 'bg'=>'#fce4f3','color'=>'#e83e8c'],
                        ['label'=>__('Consultation Booked'), 'count'=> $booked,     'bg'=>'#d4edda','color'=>'#28a745'],
                        ['label'=>__('Converted'),           'count'=> $converted,  'bg'=>'#d1ecf1','color'=>'#17a2b8'],
                    ];
                    $base = max($totalLeads, 1);
                    @endphp
                    @foreach($steps as $i => $step)
                    <div class="funnel-step" style="background:{{ $step['bg'] }};margin-left:{{ $i * 12 }}px;margin-right:{{ $i * 12 }}px">
                        <div>
                            <div class="label" style="color:{{ $step['color'] }}">{{ $step['label'] }}</div>
                            <div class="pct" style="color:{{ $step['color'] }}">
                                {{ round(($step['count'] / $base) * 100, 1) }}% of total
                            </div>
                        </div>
                        <div class="count" style="color:{{ $step['color'] }}">{{ number_format($step['count']) }}</div>
                    </div>
                    @if(!$loop->last)
                    <div class="funnel-arrow">▼</div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Lead sources + daily line --}}
        <div class="col-lg-7 mb-3">
            <div class="rpt-card card mb-3">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-chart-line text-primary mr-2"></i>{{ __('New Leads per Day') }}
                    </h5>
                    <a href="{{ route('reports.export', array_merge(request()->query(), ['type'=>'leads'])) }}"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download mr-1"></i>CSV
                    </a>
                </div>
                <div class="card-body py-2"><div id="leadDayChart"></div></div>
            </div>
            <div class="rpt-card card">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-share-alt text-warning mr-2"></i>{{ __('By Source') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('Source') }}</th>
                                <th class="text-center">{{ __('Total') }}</th>
                                <th class="text-center">{{ __('Converted') }}</th>
                                <th>{{ __('Conv. Rate') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bySource as $s)
                            @php $cr = $s->total > 0 ? round(($s->converted / $s->total) * 100, 1) : 0; @endphp
                            <tr>
                                <td class="font-weight-600">{{ ucfirst($s->source ?? 'Unknown') }}</td>
                                <td class="text-center">{{ $s->total }}</td>
                                <td class="text-center text-success font-weight-600">{{ $s->converted }}</td>
                                <td>
                                    <div class="d-flex align-items-center" style="gap:.4rem">
                                        <div style="flex:1;height:5px;border-radius:5px;background:#e9ecef;overflow:hidden">
                                            <div style="height:100%;width:{{ $cr }}%;background:#28a745;border-radius:5px"></div>
                                        </div>
                                        <small class="font-weight-600">{{ $cr }}%</small>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">{{ __('No data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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
    var days = @json($chartLeadDays);
    new ApexCharts(document.querySelector('#leadDayChart'), {
        chart:  { type:'area', height:160, toolbar:{ show:false }, sparkline:{ enabled:false } },
        series: [{ name:'{{ __("New Leads") }}', data: days.map(function(d){ return d.total; }) }],
        xaxis:  { categories: days.map(function(d){ return d.label; }), labels:{ rotate:-35, style:{ fontSize:'10px' } } },
        colors: ['#e83e8c'],
        stroke: { curve:'smooth', width:2 },
        fill:   { type:'gradient', gradient:{ opacityFrom:.3, opacityTo:.02 } },
        dataLabels: { enabled:false },
        grid: { borderColor:'#f0f0f0' },
    }).render();
})();
</script>
@stop
