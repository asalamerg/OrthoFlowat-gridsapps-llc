@extends('layoutes.admin.mastar')
@section('title', 'Dashboard')

@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{ __('Dashboard') }}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a>
                    </li>
                    <li class="breadcrumb-item active">{{ __('Dashboard') }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('styles')
<style>
    .card { margin-bottom: 0 !important; }

    /* stat cards */
    .card.card-statistics .highlight-icon { font-size: 3.125rem; }
    .card.card-statistics p { margin-bottom: 0.25rem; font-size: 16px; }
    .card-statistics .card-body { padding: 2rem 1.25rem; }

    /* today schedule table */
    .schedule-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .3px;
    }
    .badge-pending   { background:#fff3cd; color:#856404; }
    .badge-confirmed { background:#cfe2ff; color:#084298; }
    .badge-completed { background:#d1e7dd; color:#0a3622; }
    .badge-cancelled { background:#f8d7da; color:#842029; }
    .badge-no_show   { background:#e2e3e5; color:#41464b; }

    /* completion rate ring */
    .rate-ring {
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; font-weight: 700; color: #fff;
        background: conic-gradient(#28a745 {{ (is_array($completionRate ?? null) || !is_numeric($completionRate ?? null)) ? 0 : $completionRate }}%, #dee2e6 0%);
    }
    .rate-ring-inner {
        width: 60px; height: 60px;
        border-radius: 50%; background: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; font-weight: 700; color: #28a745;
    }

    /* section headers */
    .section-title {
        font-size: 1rem; font-weight: 700;
        color: #5e5873; border-left: 4px solid #7367f0;
        padding-left: 10px; margin-bottom: 1rem;
    }

    .clearfix::after { display: none !important; }
    .float-left  { float: left !important; }
    .float-right { float: right !important; }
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

    $safeUrl = function ($value) {
        if (is_array($value)) {
            if (isset($value['url']) && is_string($value['url'])) {
                return $value['url'];
            }

            $first = reset($value);
            return is_string($first) ? $first : '#';
        }

        return is_string($value) ? $value : '#';
    };

    $safeNumber = function ($value) {
        if (is_array($value)) {
            return count($value);
        }

        if ($value instanceof \Countable) {
            return count($value);
        }

        return is_numeric($value) ? $value : 0;
    };

    $safeText = function ($value) {
        if (is_array($value)) {
            $first = reset($value);
            return is_scalar($first) ? (string) $first : '';
        }

        if ($value instanceof \Illuminate\Support\Collection) {
            $first = $value->first();
            return is_scalar($first) ? (string) $first : '';
        }

        return is_scalar($value) ? (string) $value : '';
    };
@endphp
<section id="dental-dashboard">

    {{-- ─────────────────────────────────────────── --}}
    {{-- ROW 1 — 6 KPI STAT CARDS --}}
    {{-- ─────────────────────────────────────────── --}}
    <div class="row mb-2 box-wrap mt-2">

        {{-- Today's Appointments --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <a href="{{ route('appointments.index') }}" class="text-decoration-none">
                <div class="card card-statistics h-100 box" style="background:#7367f0;">
                    <div class="card-body d-flex align-items-center">
                        <div class="clearfix d-flex w-100">
                            <div class="float-left w-50">
                                <i class="fas fa-calendar-day highlight-icon text-white"></i>
                            </div>
                            <div class="float-right w-50 text-center">
                                <p class="card-text text-white">{{ __("Today's Appts") }}</p>
                                <h4 class="text-white">{{ $todayAppointments }}</h4>
                                <small class="text-white opacity-75">
                                    {{ $pendingAppointments }} {{ __('pending') }}
                                    &bull;
                                    {{ $confirmedAppointments }} {{ __('confirmed') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Total Patients --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <a href="{{ route('patients.index') }}" class="text-decoration-none">
                <div class="card card-statistics h-100 box" style="background:#28c76f;">
                    <div class="card-body d-flex align-items-center">
                        <div class="clearfix d-flex w-100">
                            <div class="float-left w-50">
                                <i class="fas fa-users highlight-icon text-white"></i>
                            </div>
                            <div class="float-right w-50 text-center">
                                <p class="card-text text-white">{{ __('Total Patients') }}</p>
                                <h4 class="text-white">{{ $totalPatients }}</h4>
                                <small class="text-white opacity-75">
                                    +{{ $newPatientsWeek }} {{ __('this week') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Active Doctors --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <a href="{{ $safeUrl(route('doctors.index')) }}" class="text-decoration-none">
                <div class="card card-statistics h-100 box" style="background:#00cfe8;">
                    <div class="card-body d-flex align-items-center">
                        <div class="clearfix d-flex w-100">
                            <div class="float-left w-50">
                                <i class="fas fa-user-md highlight-icon text-white"></i>
                            </div>
                            <div class="float-right w-50 text-center">
                                <p class="card-text text-white">{{ $safeLang('Active Doctors') }}</p>
                                <h4 class="text-white">{{ $safeNumber($totalDoctors) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Active Services --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <a href="{{ $safeUrl(route('services.index')) }}" class="text-decoration-none">
                <div class="card card-statistics h-100 box" style="background:#ff9f43;">
                    <div class="card-body d-flex align-items-center">
                        <div class="clearfix d-flex w-100">
                            <div class="float-left w-50">
                                <i class="fas fa-tooth highlight-icon text-white"></i>
                            </div>
                            <div class="float-right w-50 text-center">
                                <p class="card-text text-white">{{ $safeLang('Services') }}</p>
                                <h4 class="text-white">{{ $safeNumber($totalServices) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- New Inquiries (this week) --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <a href="{{ $safeUrl(route('contacts.index')) }}" class="text-decoration-none">
                <div class="card card-statistics h-100 box" style="background:#ea5455;">
                    <div class="card-body d-flex align-items-center">
                        <div class="clearfix d-flex w-100">
                            <div class="float-left w-50">
                                <i class="fas fa-headset highlight-icon text-white"></i>
                            </div>
                            <div class="float-right w-50 text-center">
                                <p class="card-text text-white">{{ $safeLang('New Inquiries') }}</p>
                                <h4 class="text-white">{{ $safeNumber($newContacts) }}</h4>
                                <small class="text-white opacity-75">{{ $safeLang('this week') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Monthly Completion Rate --}}
        <div class="col-xl-2 col-lg-4 col-md-6 my-1">
            <div class="card card-statistics h-100 box" style="background:#1e1e2d;">
                <div class="card-body d-flex align-items-center justify-content-center flex-column text-center">
                    <p class="card-text text-white mb-1">{{ $safeLang('Completion Rate') }}</p>
                    <div class="rate-ring mx-auto">
                        <div class="rate-ring-inner">{{ $safeNumber($completionRate) }}%</div>
                    </div>
                    <small class="text-white opacity-75 mt-1">
                        {{ $safeNumber($monthlyCompleted) }}/{{ $safeNumber($monthlyTotal) }} {{ $safeLang('this month') }}
                    </small>
                </div>
            </div>
        </div>

    </div>
    {{-- / ROW 1 --}}

    {{-- ─────────────────────────────────────────── --}}
    {{-- ROW 2 — TODAY'S SCHEDULE + QUICK ACTIONS --}}
    {{-- ─────────────────────────────────────────── --}}
    <div class="row match-height mt-2">

        {{-- Today's Appointment Schedule --}}
        <div class="col-lg-8 col-12 mb-2">
            <div class="card card-revenue-budget h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-check text-primary mr-1"></i>
                        {{ __("Today's Schedule") }} — {{ now()->format('D, d M Y') }}
                    </h4>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">
                        {{ __('View All') }}
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($upcomingAppointments->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 d-block opacity-50"></i>
                            {{ __('No appointments scheduled for today.') }}
                        </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{ __('Time') }}</th>
                                    <th>{{ __('Patient') }}</th>
                                    <th>{{ __('Doctor') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingAppointments as $appt)
                                <tr>
                                    <td class="font-weight-bold">
                                        {{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}
                                    </td>
                                    <td>
                                        @if($appt->patient)
                                            <a href="{{ route('patients.show', $appt->patient->id) }}">
                                                {{ $appt->patient->name }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $appt->patient->phone }}</small>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($appt->doctor)
                                            {{ $appt->doctor->name }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="schedule-badge badge-{{ $appt->status }}">
                                            {{ ucfirst($appt->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('appointments.edit', $appt->id) }}"
                                           class="btn btn-sm btn-flat-secondary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Quick Actions + Monthly Summary --}}
        <div class="col-lg-4 col-12 mb-2">

            {{-- Quick Actions --}}
            <div class="card mb-2">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning mr-1"></i>
                        {{ __('Quick Actions') }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2" style="gap:.6rem;">
                        <a href="{{ route('appointments.create') }}"
                           class="btn btn-primary btn-block d-flex align-items-center justify-content-center">
                            <i class="fas fa-calendar-plus mr-1"></i>
                            {{ __('New Appointment') }}
                        </a>
                        <a href="{{ route('patients.create') }}"
                           class="btn btn-success btn-block d-flex align-items-center justify-content-center mt-1">
                            <i class="fas fa-user-plus mr-1"></i>
                            {{ __('Add Patient') }}
                        </a>
                        <a href="{{ route('contacts.index') }}"
                           class="btn btn-warning btn-block d-flex align-items-center justify-content-center mt-1">
                            <i class="fas fa-headset mr-1"></i>
                            {{ __('View Inquiries') }}
                            @if($newContacts > 0)
                                <span class="badge badge-light ml-1">{{ $newContacts }}</span>
                            @endif
                        </a>
                        <a href="{{ route('doctors.index') }}"
                           class="btn btn-info btn-block d-flex align-items-center justify-content-center mt-1">
                            <i class="fas fa-user-md mr-1"></i>
                            {{ __('Doctors & Schedules') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- This Month Summary --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-bar text-success mr-1"></i>
                        {{ __('This Month') }}
                    </h4>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ __('Total Appointments') }}
                            <span class="badge badge-primary badge-pill">{{ $monthlyTotal }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ __('Completed') }}
                            <span class="badge badge-success badge-pill">{{ $monthlyCompleted }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ __('Pending / Confirmed') }}
                            <span class="badge badge-warning badge-pill">
                                {{ $monthlyTotal - $monthlyCompleted }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ __('New Patients') }}
                            <span class="badge badge-info badge-pill">{{ $newPatientsWeek }}</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    {{-- / ROW 2 --}}

    {{-- ─────────────────────────────────────────── --}}
    {{-- ROW 3 — LATEST SERVICES + LATEST BLOGS --}}
    {{-- ─────────────────────────────────────────── --}}
    <div class="row match-height mt-1">

        {{-- Latest Services --}}
        <div class="col-lg-6 col-12 mb-2">
            <div class="card card-revenue-budget h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-tooth text-warning mr-1"></i>
                        {{ __('Latest Services') }}
                    </h4>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-warning">
                        {{ __('Manage') }}
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Image') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $service)
                                <tr>
                                    <td>{{ $service->id }}</td>
                                    <td>
                                        <a href="{{ route('services.edit', $service->id) }}">
                                            {{ $safeText($service->title) }}
                                        </a>
                                    </td>
                                    <td>
                                        <img src="{{ $safeText($service->image) }}" width="50"
                                             style="border-radius:6px;object-fit:cover;height:36px;"
                                             loading="lazy" alt="">
                                    </td>
                                    <td>
                                        <span class="schedule-badge {{ $service->status == 1 ? 'badge-confirmed' : 'badge-cancelled' }}">
                                            {{ $service->status == 1 ? __('Active') : __('Hidden') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        {{ __('No services added yet.') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Latest Blog Posts --}}
        <div class="col-lg-6 col-12 mb-2">
            <div class="card card-revenue-budget h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-newspaper text-info mr-1"></i>
                        {{ __('Latest Blog Posts') }}
                    </h4>
                    <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-info">
                        {{ __('Manage') }}
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Image') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>
                                        <a href="{{ route('blogs.edit', $blog->id) }}">
                                            {{ Str::limit($safeText($blog->title), 35) }}
                                        </a>
                                    </td>
                                    <td>
                                        <img src="{{ $safeText($blog->image) }}" width="50"
                                             style="border-radius:6px;object-fit:cover;height:36px;"
                                             loading="lazy" alt="">
                                    </td>
                                    <td>
                                        <span class="schedule-badge {{ $blog->status == 1 ? 'badge-confirmed' : 'badge-cancelled' }}">
                                            {{ $blog->status == 1 ? __('Published') : __('Draft') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        {{ __('No blog posts yet.') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    {{-- / ROW 3 --}}

</section>
@stop
