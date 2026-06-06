@extends('layoutes.admin.mastar')
@section('title', __('surveys.responses') . ' #' . $response->id)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Response #{{ $response->id }}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.index') }}">{{ __('surveys.plural') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.responses.index', $survey->id) }}">{{ $survey->title }}</a></li>
                    <li class="breadcrumb-item active">Response #{{ $response->id }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Response Details -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-white">Response Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th>{{ __('surveys.respondent') }}</th>
                            <td>{{ $response->respondent_name }}</td>
                        </tr>
                        <tr>
                            <th>IP Address</th>
                            <td>{{ $response->ip_address }}</td>
                        </tr>
                        <tr>
                            <th>Started At</th>
                            <td>{{ $response->started_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Completed At</th>
                            <td>{{ $response->completed_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('surveys.duration') }}</th>
                            <td>{{ $response->formatted_duration }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($response->is_complete)
                                    <span class="badge badge-success">Completed</span>
                                @else
                                    <span class="badge badge-warning">Incomplete</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Answers -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-white">Answers</h5>
                </div>
                <div class="card-body">
                    @foreach($survey->questions as $question)
                        @php
                            $answer = $response->getAnswerForQuestion($question->id);
                        @endphp
                        <div class="mb-4 pb-3 border-bottom">
                            <strong>{{ $question->label }}</strong>
                            @if($question->is_required)
                                <span class="text-danger">*</span>
                            @endif
                            <br>
                            
                            @if($answer)
                                @switch($question->type)
                                    @case('rating')
                                        @php
                                            $rating = (int) $answer->answer_text;
                                            $max = $question->settings['max'] ?? 5;
                                        @endphp
                                        <div class="mt-2">
                                            @for($i = 1; $i <= $max; $i++)
                                                <i class="fa fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <span class="ms-2">({{ $rating }}/{{ $max }})</span>
                                        </div>
                                        @break
                                        
                                    @case('yes_no')
                                        <span class="badge {{ $answer->answer_text === 'yes' ? 'badge-success' : 'badge-secondary' }} mt-2">
                                            {{ ucfirst($answer->answer_text) }}
                                        </span>
                                        @break
                                        
                                    @case('file')
                                        @if($answer->answer_file)
                                            <a href="{{ asset('storage/' . $answer->answer_file) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fa fa-download"></i> View File
                                            </a>
                                        @else
                                            <span class="text-muted">No file uploaded</span>
                                        @endif
                                        @break
                                        
                                    @case('checkbox')
                                        @php
                                            $values = json_decode($answer->answer_text, true) ?? [];
                                        @endphp
                                        <div class="mt-2">
                                            @foreach($values as $value)
                                                <span class="badge badge-info me-1">{{ $value }}</span>
                                            @endforeach
                                        </div>
                                        @break
                                        
                                    @default
                                        <p class="mt-2 mb-0 p-2 bg-light rounded">{{ $answer->display_value }}</p>
                                @endswitch
                            @else
                                <span class="text-muted mt-2 d-block">No answer</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@stop
