@extends('layoutes.admin.mastar')
@section('title', __('surveys.analytics') . ' - ' . $survey->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{ __('surveys.analytics') }}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.index') }}">{{ __('surveys.plural') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.edit', $survey->id) }}">{{ $survey->title }}</a></li>
                    <li class="breadcrumb-item active">{{ __('surveys.analytics') }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('styles')
<style>
.analytics-card {
    transition: transform 0.2s;
}
.analytics-card:hover {
    transform: translateY(-5px);
}
.chart-container {
    position: relative;
    height: 300px;
}
.question-analytics {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    background: #fff;
}
</style>
@stop

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card analytics-card bg-primary text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ $stats['total_responses'] }}</h3>
                    <small>Total Responses</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card analytics-card bg-success text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ $stats['completed_responses'] }}</h3>
                    <small>Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card analytics-card bg-info text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ $stats['completion_rate'] }}%</h3>
                    <small>{{ __('surveys.completion_rate') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card analytics-card bg-warning text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ gmdate('i:s', $stats['average_duration'] ?? 0) }}</h3>
                    <small>{{ __('surveys.average_duration') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card analytics-card bg-secondary text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ $stats['responses_today'] }}</h3>
                    <small>{{ __('surveys.responses_today') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card analytics-card bg-dark text-white">
                <div class="card-body text-center py-3">
                    <h3 class="mb-0 text-white">{{ $stats['responses_this_week'] }}</h3>
                    <small>{{ __('surveys.responses_this_week') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Responses Over Time Chart -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0 text-white">Responses Over Time (Last 30 Days)</h5>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="responsesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Question Analytics -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 text-white">Question Analysis</h5>
        </div>
        <div class="card-body">
            @foreach($survey->questions as $question)
                @php
                    $analytics = $questionAnalytics[$question->id] ?? ['total' => 0];
                @endphp
                <div class="question-analytics">
                    <h6>
                        <span class="badge badge-primary me-2">{{ $question->getTypeLabel() }}</span>
                        {{ $question->label }}
                    </h6>
                    <small class="text-muted">{{ $analytics['total'] }} responses</small>

                    @if($analytics['total'] > 0)
                        @switch($question->type)
                            @case('rating')
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h2 class="text-warning">
                                                <i class="fa fa-star"></i>
                                                {{ $analytics['average'] ?? 0 }}
                                            </h2>
                                            <p class="text-muted">Average Rating</p>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <canvas id="rating-chart-{{ $question->id }}" height="100"></canvas>
                                    </div>
                                </div>
                                @break

                            @case('yes_no')
                            @case('radio')
                            @case('select')
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <canvas id="pie-chart-{{ $question->id }}" height="200"></canvas>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Option</th>
                                                    <th>Count</th>
                                                    <th>%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($analytics['distribution'] ?? [] as $option => $data)
                                                    <tr>
                                                        <td>{{ $option }}</td>
                                                        <td>{{ $data['count'] }}</td>
                                                        <td>{{ $data['percentage'] }}%</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @break

                            @case('checkbox')
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <canvas id="bar-chart-{{ $question->id }}" height="100"></canvas>
                                    </div>
                                </div>
                                @break

                            @default
                                <div class="mt-3">
                                    <p class="text-muted">Text responses: {{ $analytics['total'] }}</p>
                                    @if(isset($analytics['answers']) && count($analytics['answers']) > 0)
                                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                                            @foreach(array_slice($analytics['answers'], 0, 10) as $answer)
                                                <div class="p-2 border-bottom">{{ $answer ?: '-' }}</div>
                                            @endforeach
                                            @if(count($analytics['answers']) > 10)
                                                <div class="p-2 text-muted">... and {{ count($analytics['answers']) - 10 }} more</div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                        @endswitch
                    @else
                        <p class="text-muted mt-2">No responses for this question yet.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@stop

@push('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Responses Over Time Chart
const responsesData = @json($responsesOverTime);
const labels = Object.keys(responsesData);
const data = Object.values(responsesData);

new Chart(document.getElementById('responsesChart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Responses',
            data: data,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Question Charts
@foreach($survey->questions as $question)
    @php
        $analytics = $questionAnalytics[$question->id] ?? ['total' => 0];
    @endphp

    @if($analytics['total'] > 0)
        @if($question->type === 'rating' && isset($analytics['distribution']))
            new Chart(document.getElementById('rating-chart-{{ $question->id }}'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($analytics['distribution'])) !!},
                    datasets: [{
                        label: 'Count',
                        data: {!! json_encode(array_values($analytics['distribution'])) !!},
                        backgroundColor: '#ffc107'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        @endif

        @if(in_array($question->type, ['yes_no', 'radio', 'select']) && isset($analytics['distribution']))
            new Chart(document.getElementById('pie-chart-{{ $question->id }}'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($analytics['distribution'])) !!},
                    datasets: [{
                        data: {!! json_encode(array_column($analytics['distribution'], 'count')) !!},
                        backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        @endif

        @if($question->type === 'checkbox' && isset($analytics['distribution']))
            new Chart(document.getElementById('bar-chart-{{ $question->id }}'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($analytics['distribution'])) !!},
                    datasets: [{
                        label: 'Count',
                        data: {!! json_encode(array_column($analytics['distribution'], 'count')) !!},
                        backgroundColor: '#17a2b8'
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } }
                }
            });
        @endif
    @endif
@endforeach
</script>
@endpush
