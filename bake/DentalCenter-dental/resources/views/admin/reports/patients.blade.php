@extends('layoutes.admin.mastar')
@section('title', __('Patient Retention'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Patient Retention') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Patients') }}</li>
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
.kpi-big { font-size:2rem;font-weight:700;line-height:1; }
.dr-avatar { width:36px;height:36px;border-radius:50%;background:#e9e3f8;color:#6f42c1;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0; }
</style>
@stop

@section('content')
<div class="container-fluid">

    @include('admin.reports._period_picker', ['current_route' => 'reports.patients'])

    {{-- KPI row --}}
    <div class="row mb-3">
        @php
        $kpis = [
            ['label'=>__('New Patients'),       'value'=>number_format($newPatients),       'color'=>'#1a6fc4','bg'=>'#e8f0fe','icon'=>'fas fa-user-plus'],
            ['label'=>__('Returning Patients'),  'value'=>number_format($returningPatients), 'color'=>'#28a745','bg'=>'#d4edda','icon'=>'fas fa-redo'],
            ['label'=>__('Active This Period'),  'value'=>number_format($activePatients),    'color'=>'#fd7e14','bg'=>'#fde8d8','icon'=>'fas fa-user-check'],
        ];
        @endphp
        @foreach($kpis as $k)
        <div class="col-lg-4 mb-3">
            <div class="rpt-card card">
                <div class="card-body d-flex align-items-center" style="gap:1rem">
                    <div style="width:52px;height:52px;border-radius:14px;background:{{ $k['bg'] }};color:{{ $k['color'] }};display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0">
                        <i class="{{ $k['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="kpi-big" style="color:{{ $k['color'] }}">{{ $k['value'] }}</div>
                        <div style="font-size:.78rem;color:#6e84a3;font-weight:500">{{ $k['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row mb-3">
        {{-- Monthly growth chart --}}
        <div class="col-lg-7 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-chart-area text-primary mr-2"></i>{{ __('New Patients per Month') }}
                    </h5>
                </div>
                <div class="card-body"><div id="growthChart"></div></div>
            </div>
        </div>
        {{-- Visit frequency donut --}}
        <div class="col-lg-5 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-redo text-success mr-2"></i>{{ __('Visit Frequency') }}
                    </h5>
                </div>
                <div class="card-body"><div id="freqChart"></div></div>
            </div>
        </div>
    </div>

    {{-- Top patients table --}}
    <div class="rpt-card card">
        <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
            <h5 class="mb-0 font-weight-700">
                <i class="fas fa-star text-warning mr-2"></i>{{ __('Most Active Patients') }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('Patient') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th class="text-center">{{ __('Appointments') }}</th>
                            <th>{{ __('Patient Since') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topPatients as $i => $p)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center" style="gap:.6rem">
                                    <div class="dr-avatar">{{ Str::upper(Str::substr($p->name, 0, 1)) }}</div>
                                    <div class="font-weight-600">{{ $p->name }}</div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $p->phone }}</td>
                            <td class="text-center">
                                <span class="badge badge-pill badge-primary">{{ $p->appt_count }}</span>
                            </td>
                            <td class="text-muted small">{{ $p->created_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">{{ __('No data for this period') }}</td></tr>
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
    var growth = @json($monthlyGrowth);
    var months = Object.keys(growth);
    var vals   = Object.values(growth);

    new ApexCharts(document.querySelector('#growthChart'), {
        chart:   { type:'area', height:260, toolbar:{ show:false } },
        series:  [{ name:'{{ __("New Patients") }}', data: vals }],
        xaxis:   { categories: months },
        colors:  ['#1a6fc4'],
        stroke:  { curve:'smooth', width:2.5 },
        fill:    { type:'gradient', gradient:{ opacityFrom:.3, opacityTo:.02 } },
        dataLabels: { enabled:false },
        grid: { borderColor:'#f0f0f0' },
    }).render();

    var freq = @json($frequencyBuckets);
    if (Object.keys(freq).length > 0) {
        new ApexCharts(document.querySelector('#freqChart'), {
            chart:   { type:'donut', height:260, toolbar:{ show:false } },
            series:  Object.values(freq),
            labels:  Object.keys(freq),
            colors:  ['#1a6fc4','#28a745','#fd7e14','#6f42c1'],
            legend:  { position:'bottom' },
            plotOptions: { pie: { donut: { size:'60%' } } },
            dataLabels: { enabled:true },
        }).render();
    }
})();
</script>
@stop
