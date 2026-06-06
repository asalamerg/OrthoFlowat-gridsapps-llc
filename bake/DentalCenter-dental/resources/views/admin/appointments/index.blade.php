@extends('layoutes.admin.mastar')
@section('title', 'Appointments')

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>Appointments</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Appointments</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.sp{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:.73rem;font-weight:600;}
.sp::before{content:'';width:6px;height:6px;border-radius:50%;}
.sp-pending     {background:#fef3c7;color:#92400e;}  .sp-pending::before    {background:#f59e0b;}
.sp-confirmed   {background:#dbeafe;color:#1e40af;}  .sp-confirmed::before  {background:#3b82f6;}
.sp-completed   {background:#dcfce7;color:#166534;}  .sp-completed::before  {background:#22c55e;}
.sp-cancelled   {background:#fee2e2;color:#991b1b;}  .sp-cancelled::before  {background:#ef4444;}
.sp-no_show     {background:#f1f5f9;color:#475569;}  .sp-no_show::before    {background:#94a3b8;}
.sp-rescheduled {background:#ede9fe;color:#5b21b6;}  .sp-rescheduled::before{background:#8b5cf6;}
.status-tab{display:inline-block;padding:4px 14px;border-radius:20px;font-size:.78rem;font-weight:600;cursor:pointer;text-decoration:none;border:.5px solid transparent;transition:all .15s;}
.status-tab.active{background:var(--primary,#1a6fc4);color:#fff;border-color:var(--primary,#1a6fc4);}
.status-tab:not(.active){background:#f8fafc;color:#475569;border-color:#e2e8f0;}
.status-tab:not(.active):hover{border-color:#1a6fc4;color:#1a6fc4;}
</style>
@stop

@section('content')
@php
    $safeLang = function ($key) {
        $value = __($key);
        if (is_array($value)) {
            return $key;
        }

        return is_scalar($value) ? (string) $value : $key;
    };

    $safeText = function ($value, $fallback = '—') {
        if (is_string($value) || is_numeric($value)) {
            return (string) $value;
        }

        if (is_array($value)) {
            $first = reset($value);
            return (is_string($first) || is_numeric($first)) ? (string) $first : $fallback;
        }

        if ($value instanceof \Illuminate\Support\Collection) {
            $first = $value->first();
            return (is_string($first) || is_numeric($first)) ? (string) $first : $fallback;
        }

        return $fallback;
    };

    $safeUrl = function ($value) {
        if (is_string($value)) {
            return $value;
        }

        if (is_array($value)) {
            if (isset($value['url']) && is_string($value['url'])) {
                return $value['url'];
            }

            $first = reset($value);
            return is_string($first) ? $first : '#';
        }

        return '#';
    };
@endphp
<div class="container-fluid">

    {{-- Status tab filter --}}
    <div class="mb-2 d-flex align-items-center flex-wrap" style="gap:.4rem;">
        <a href="{{ $safeUrl(route('appointments.index')) }}"
           class="status-tab {{ !request('status') ? 'active' : '' }}">
            {{ $safeLang('All') }}
        </a>
        @foreach([
            ['pending',     'Pending'],
            ['confirmed',   'Confirmed'],
            ['completed',   'Completed'],
            ['no_show',     'No Show'],
            ['cancelled',   'Cancelled'],
            ['rescheduled', 'Rescheduled'],
        ] as [$st, $label])
        <a href="{{ $safeUrl(route('appointments.index', ['status' => $st] + request()->except('status','page'))) }}"
           class="status-tab {{ request('status') === $st ? 'active' : '' }}">
            {{ $safeLang($label) }}
        </a>
        @endforeach

        {{-- Calendar view button --}}
        <a href="{{ $safeUrl(route('appointments.calendar')) }}"
           class="btn btn-sm btn-outline-primary ml-auto">
            <i class="fas fa-calendar-alt mr-1"></i>{{ $safeLang('Calendar View') }}
        </a>
    </div>

    {{-- Search + date filter --}}
    <div class="card mb-1">
        <div class="card-body py-2">
            <form method="GET" action="{{ $safeUrl(route('appointments.index')) }}" class="row g-2 align-items-end">
                @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="{{ $safeLang('Patient name or phone...') }}"
                           value="{{ $safeText(request('search'), '') }}">
                </div>
                <div class="col-md-2">
                    <select name="doctor_id" class="form-control form-control-sm">
                        <option value="">{{ $safeLang('All doctors') }}</option>
                        @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            {{ $safeText($doctor->name, 'Doctor') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="{{ $safeText(request('date_from'), '') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="{{ $safeText(request('date_to'), '') }}">
                </div>
                <div class="col-md-3 d-flex" style="gap:.4rem;">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fas fa-search mr-1"></i>{{ $safeLang('Filter') }}
                    </button>
                    <a href="{{ $safeUrl(route('appointments.index')) }}" class="btn btn-outline-secondary btn-sm px-3">
                        {{ $safeLang('Reset') }}
                    </a>
                    @can('create_appointments')
                    <a href="{{ $safeUrl(route('appointments.create')) }}" class="btn btn-primary btn-sm px-3 ml-auto">
                        <i class="fas fa-plus mr-1"></i>{{ $safeLang('New') }}
                    </a>
                    @endcan
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h4 class="card-title mb-0">
                {{ $safeLang('Appointments') }}
                <span class="badge badge-primary ml-1">{{ $appointments->total() }}</span>
            </h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>{{ $safeLang('Date / Time') }}</th>
                            <th>{{ $safeLang('Patient') }}</th>
                            <th>{{ $safeLang('Doctor') }}</th>
                            <th>{{ $safeLang('Service') }}</th>
                            <th>{{ $safeLang('Status') }}</th>
                            <th>{{ $safeLang('Source') }}</th>
                            <th>{{ $safeLang('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                        <tr>
                            <td>
                                <div class="font-weight-bold" style="font-size:.88rem;">
                                    {{ $appt->date?->format('d M Y') }}
                                </div>
                                @if($appt->start_time)
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}
                                    @if($appt->end_time)
                                    — {{ \Carbon\Carbon::parse($appt->end_time)->format('h:i A') }}
                                    @endif
                                </div>
                                @endif
                            </td>
                            <td>
                                @if($appt->patient)
                                <div class="font-weight-bold" style="font-size:.88rem;">{{ $safeText($appt->patient->name) }}</div>
                                <div class="small text-muted">{{ $safeText($appt->patient->phone) }}</div>
                                @elseif($appt->client_name)
                                <div class="font-weight-bold" style="font-size:.88rem;">{{ $safeText($appt->client_name) }}</div>
                                <div class="small text-muted">{{ $safeText($appt->client_phone) }}</div>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small">{{ $safeText($appt->doctor?->name) }}</td>
                            <td class="small text-muted">{{ $safeText($appt->relatedService?->title) }}</td>
                            <td>
                                <span class="sp sp-{{ $appt->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
                                </span>
                            </td>
                            <td class="small text-muted">
                                {{ ucwords(str_replace('_', ' ', $safeText($appt->source))) }}
                            </td>
                            <td>
                                <div class="d-flex" style="gap:.25rem;">
                                    @can('update_appointments')

                                    {{-- Confirm --}}
                                    @if($appt->status === 'pending')
                                    <form method="POST" action="{{ $safeUrl(route('appointments.confirm', $appt->id)) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-flat-secondary text-primary" title="{{ $safeLang('Confirm') }}">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Complete --}}
                                    @if(in_array($appt->status, ['pending','confirmed']))
                                    <form method="POST" action="{{ $safeUrl(route('appointments.complete', $appt->id)) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-flat-secondary text-success" title="{{ $safeLang('Complete') }}">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    </form>

                                    {{-- No Show --}}
                                    <form method="POST" action="{{ $safeUrl(route('appointments.no-show', $appt->id)) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-flat-secondary text-secondary" title="{{ $safeLang('No Show') }}">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Edit --}}
                                                <a href="{{ $safeUrl(route('appointments.edit', $appt->id)) }}"
                                                    class="btn btn-sm btn-flat-secondary" title="{{ $safeLang('Edit') }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endcan

                                    @can('delete_appointments')
                                    <form id="Row{{ $appt->id }}" method="POST"
                                                                                    action="{{ $safeUrl(route('appointments.destroy', $appt->id)) }}" style="display:none;">
                                        @csrf @method('DELETE')
                                    </form>
                                    <button class="btn btn-sm btn-flat-secondary text-danger remove_record"
                                                                                        id="{{ $appt->id }}" title="{{ $safeLang('Delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                                {{ $safeLang('No appointments found.') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($appointments->hasPages())
        <div class="card-footer">{{ $appointments->links() }}</div>
        @endif
    </div>

</div>
@stop

@push('vendor-scripts')
    @include('includes.notify.delete')
@endpush
