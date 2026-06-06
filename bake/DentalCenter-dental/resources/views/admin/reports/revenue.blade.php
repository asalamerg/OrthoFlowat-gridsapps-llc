@extends('layoutes.admin.mastar')
@section('title', __('Revenue Report'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Revenue Report') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Revenue') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.rpt-card   { border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06); }
.kpi-big    { font-size:2.2rem;font-weight:700;line-height:1; }
.kpi-sub    { font-size:.78rem;color:#6e84a3;font-weight:500;margin-top:.2rem; }
.period-btn { padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;border:1px solid #dee2e6;background:#fff;cursor:pointer;text-decoration:none;color:#495057;transition:all .15s; }
.period-btn.active,.period-btn:hover { background:#1a6fc4;color:#fff;border-color:#1a6fc4; }
.method-dot { width:10px;height:10px;border-radius:50%;display:inline-block;margin-right:5px; }
</style>
@stop

@section('content')
<div class="container-fluid">

    {{-- Period picker --}}
    @include('admin.reports._period_picker', ['current_route' => 'reports.revenue'])

    {{-- KPI row --}}
    <div class="row mb-3">
        @php
        $kpis = [
            ['label' => __('Total Collected'),  'value' => '₪ ' . number_format($totalRevenue, 0),  'icon' => 'fas fa-coins',         'color' => '#28a745', 'bg' => '#d4edda'],
            ['label' => __('Total Invoiced'),   'value' => '₪ ' . number_format($totalInvoiced, 0), 'icon' => 'fas fa-file-invoice',  'color' => '#1a6fc4', 'bg' => '#e8f0fe'],
            ['label' => __('Outstanding'),      'value' => '₪ ' . number_format($outstanding, 0),   'icon' => 'fas fa-exclamation',   'color' => '#dc3545', 'bg' => '#f8d7da'],
            ['label' => __('Avg. Invoice'),     'value' => '₪ ' . number_format($avgInvoice, 0),    'icon' => 'fas fa-receipt',       'color' => '#fd7e14', 'bg' => '#fde8d8'],
            ['label' => __('Invoice Count'),    'value' => $invoiceCount,                            'icon' => 'fas fa-list-alt',      'color' => '#6f42c1', 'bg' => '#e9e3f8'],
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

    {{-- Revenue over time chart --}}
    <div class="row mb-3">
        <div class="col-lg-8 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-chart-line text-success mr-2"></i>{{ __('Revenue Over Time') }}
                    </h5>
                    <a href="{{ route('reports.export', array_merge(request()->query(), ['type' => 'revenue'])) }}"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download mr-1"></i>{{ __('CSV') }}
                    </a>
                </div>
                <div class="card-body">
                    <div id="revenueChart"></div>
                </div>
            </div>
        </div>

        {{-- Payment method donut --}}
        <div class="col-lg-4 mb-3">
            <div class="rpt-card card h-100">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-credit-card text-primary mr-2"></i>{{ __('By Payment Method') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div id="methodChart"></div>
                    <div class="mt-3">
                        @php $methodColors = ['cash'=>'#28a745','card'=>'#1a6fc4','bank_transfer'=>'#fd7e14','insurance'=>'#6f42c1','online'=>'#e83e8c']; @endphp
                        @foreach($byMethod as $m)
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="small">
                                <span class="method-dot" style="background:{{ $methodColors[$m->method] ?? '#6c757d' }}"></span>
                                {{ ucfirst(str_replace('_', ' ', $m->method)) }}
                            </span>
                            <span class="small font-weight-600">₪ {{ number_format($m->total, 0) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top services by revenue --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="rpt-card card">
                <div class="card-header bg-transparent border-0 pb-0 pt-3 px-3">
                    <h5 class="mb-0 font-weight-700">
                        <i class="fas fa-tooth text-warning mr-2"></i>{{ __('Revenue by Service / Treatment') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Service / Item') }}</th>
                                    <th>{{ __('Units Sold') }}</th>
                                    <th>{{ __('Revenue') }}</th>
                                    <th>{{ __('Share') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = $byService->sum('revenue') ?: 1; @endphp
                                @forelse($byService as $i => $row)
                                <tr>
                                    <td class="text-muted">{{ $i + 1 }}</td>
                                    <td class="font-weight-600">{{ Str::limit($row->description, 45) }}</td>
                                    <td>{{ number_format($row->qty) }}</td>
                                    <td class="font-weight-700 text-success">₪ {{ number_format($row->revenue, 0) }}</td>
                                    <td style="width:180px">
                                        <div class="d-flex align-items-center" style="gap:.5rem">
                                            <div class="progress flex-grow-1" style="height:6px;border-radius:6px">
                                                <div class="progress-bar bg-success"
                                                     style="width:{{ round(($row->revenue / $grandTotal) * 100) }}%"></div>
                                            </div>
                                            <span class="small text-muted" style="width:30px">{{ round(($row->revenue / $grandTotal) * 100) }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('No data') }}</td></tr>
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
(function () {
    'use strict';

    var days    = @json($days);
    var labels  = days.map(function(d){ return d.label; });
    var totals  = days.map(function(d){ return parseFloat(d.total); });

    // Revenue line chart
    new ApexCharts(document.querySelector('#revenueChart'), {
        chart:  { type: 'area', height: 280, toolbar: { show: false }, sparkline: { enabled: false } },
        series: [{ name: '{{ __("Revenue (₪)") }}', data: totals }],
        xaxis:  { categories: labels, labels: { rotate: -35, style: { fontSize: '11px' } } },
        yaxis:  { labels: { formatter: function(v){ return '₪' + Math.round(v).toLocaleString(); } } },
        colors: ['#28a745'],
        stroke: { curve: 'smooth', width: 2.5 },
        fill:   { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: .35, opacityTo: .05 } },
        tooltip:{ y: { formatter: function(v){ return '₪ ' + v.toLocaleString(); } } },
        grid:   { borderColor: '#f0f0f0' },
        dataLabels: { enabled: false },
    }).render();

    // Method donut
    var methods = @json($byMethod);
    if (methods.length > 0) {
        var methodColors = { cash:'#28a745', card:'#1a6fc4', bank_transfer:'#fd7e14', insurance:'#6f42c1', online:'#e83e8c' };
        new ApexCharts(document.querySelector('#methodChart'), {
            chart:   { type: 'donut', height: 200, toolbar: { show: false } },
            series:  methods.map(function(m){ return parseFloat(m.total); }),
            labels:  methods.map(function(m){ return m.method.replace('_',' '); }),
            colors:  methods.map(function(m){ return methodColors[m.method] || '#6c757d'; }),
            legend:  { show: false },
            plotOptions: { pie: { donut: { size: '65%' } } },
            dataLabels: { enabled: false },
            tooltip: { y: { formatter: function(v){ return '₪ ' + Math.round(v).toLocaleString(); } } },
        }).render();
    }
})();
</script>
@stop
