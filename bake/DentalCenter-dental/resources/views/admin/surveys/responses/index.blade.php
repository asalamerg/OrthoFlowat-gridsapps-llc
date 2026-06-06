@extends('layoutes.admin.mastar')
@section('title', __('surveys.responses') . ' - ' . $survey->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{ __('surveys.responses') }}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.index') }}">{{ __('surveys.plural') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.edit', $survey->id) }}">{{ $survey->title }}</a></li>
                    <li class="breadcrumb-item active">{{ __('surveys.responses') }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body py-3">
                    <h4 class="mb-0 text-white">{{ $responses->total() }}</h4>
                    <small>{{ __('surveys.responses') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body py-3">
                    <h4 class="mb-0 text-white">{{ $survey->completion_rate }}%</h4>
                    <small>{{ __('surveys.completion_rate') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body py-3">
                    <h4 class="mb-0 text-white">{{ gmdate('i:s', $survey->average_duration ?? 0) }}</h4>
                    <small>{{ __('surveys.average_duration') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body py-3">
                    <h4 class="mb-0 text-white">{{ $survey->questions->count() }}</h4>
                    <small>{{ __('surveys.questions') }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-white">{{ $survey->title }}</h5>
            <div>
                <a href="{{ route('surveys.analytics', $survey->id) }}" class="btn btn-sm btn-success">
                    <i class="fa fa-chart-bar"></i> {{ __('surveys.analytics') }}
                </a>
                <a href="{{ route('surveys.responses.export', [$survey->id, 'xlsx']) }}" class="btn btn-sm btn-info">
                    <i class="fa fa-download"></i> Excel
                </a>
                <a href="{{ route('surveys.responses.export', [$survey->id, 'csv']) }}" class="btn btn-sm btn-secondary">
                    <i class="fa fa-download"></i> CSV
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" class="row mb-4">
                <div class="col-md-3">
                    <label>{{ __('surveys.fields.status') }}</label>
                    <select name="is_complete" class="form-control">
                        <option value="">All</option>
                        <option value="1" {{ request('is_complete') === '1' ? 'selected' : '' }}>Completed</option>
                        <option value="0" {{ request('is_complete') === '0' ? 'selected' : '' }}>Incomplete</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('surveys.responses.index', $survey->id) }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <!-- Responses Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('surveys.respondent') }}</th>
                            <th>{{ __('surveys.submitted_at') }}</th>
                            <th>{{ __('surveys.duration') }}</th>
                            <th>{{ __('surveys.fields.status') }}</th>
                            <th>{{ __('lang.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($responses as $response)
                            <tr>
                                <td>{{ $response->id }}</td>
                                <td>
                                    <strong>{{ $response->respondent_name }}</strong>
                                    <br><small class="text-muted">{{ $response->ip_address }}</small>
                                </td>
                                <td>{{ $response->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $response->formatted_duration }}</td>
                                <td>
                                    @if($response->is_complete)
                                        <span class="badge badge-success">Completed</span>
                                    @else
                                        <span class="badge badge-warning">Incomplete</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('surveys.responses.show', [$survey->id, $response->id]) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('surveys.responses.destroy', [$survey->id, $response->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('lang.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fa fa-inbox fa-3x mb-3"></i>
                                    <p>{{ __('surveys.no_responses') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $responses->links() }}
        </div>
    </div>
</div>
@stop
