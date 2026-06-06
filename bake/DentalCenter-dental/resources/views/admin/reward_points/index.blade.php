@extends('layoutes.admin.mastar')
@section('title', __('Reward Point Rules'))
@section('bredcrumb')
<div class="page-title"><div class="row align-items-center"><div class="col-6"><h3>{{ __('Reward Point Rules') }}</h3></div><div class="col-6"><ol class="breadcrumb justify-content-end"><li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li><li class="breadcrumb-item active">{{ __('Reward Rules') }}</li></ol></div></div></div>
@stop

@section('styles')
<style>
.rc { border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06); }
.step-num{width:26px;height:26px;border-radius:50%;background:#1a6fc4;color:#fff;font-size:.75rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
</style>
@stop

@section('content')
<div class="container-fluid">

<div class="alert alert-info d-flex" style="gap:.6rem;border-radius:10px;border:none;background:#e8f0fe">
    <i class="fas fa-info-circle mt-1" style="color:#1a6fc4"></i>
    <div class="small">
        <strong>{{ __('Rewards engine is active.') }}</strong>
        Points are awarded automatically when appointments are marked Complete.
        Redemption converts points to invoice discounts (10 pts = 1 currency unit).
        Expiry runs monthly via scheduler.
    </div>
</div>

<div class="row">
<div class="col-lg-7 mb-3">
<div class="card rc">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
        <h4 class="card-title mb-0"><i class="fas fa-list-alt text-primary mr-2"></i>{{ __('Earn / Redeem Rules') }}</h4>
        <a href="{{ route('reward_points.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i>{{ __('New Rule') }}</a>
    </div>
    <div class="card-body p-0">
        @if(isset($rewardPoints) && $rewardPoints->count())
        <table class="table table-hover mb-0">
            <thead class="thead-light"><tr><th>{{ __('Name') }}</th><th>{{ __('Points') }}</th><th>{{ __('Type') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody>
            @foreach($rewardPoints as $rule)
            <tr>
                <td><div class="font-weight-600">{{ $rule->name }}</div><div class="small text-muted">{{ Str::limit($rule->description,60) }}</div></td>
                <td><span class="badge badge-pill badge-primary">{{ $rule->type==='redeem'?'-':'+' }}{{ number_format($rule->points) }}</span></td>
                <td>@if($rule->type==='earn')<span class="badge badge-success">Earn</span>@elseif($rule->type==='redeem')<span class="badge badge-warning">Redeem</span>@else<span class="badge badge-secondary">Adj</span>@endif</td>
                <td>@if($rule->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Off</span>@endif</td>
                <td class="text-right">
                    <a href="{{ route('reward_points.edit',$rule->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('reward_points.destroy',$rule->id) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @else
        <div class="p-4 text-center text-muted">
            <i class="fas fa-gift fa-2x mb-2 d-block opacity-50"></i>
            {{ __('No rules yet — default: 50 points per completed appointment.') }}<br>
            <a href="{{ route('reward_points.create') }}" class="btn btn-sm btn-primary mt-2">{{ __('Create First Rule') }}</a>
        </div>
        @endif
    </div>
</div>
</div>

<div class="col-lg-5 mb-3">
    <div class="row mb-3">
        <div class="col-6"><div class="card rc text-center py-3"><div class="text-muted small mb-1">{{ __('Points in circulation') }}</div><div style="font-size:1.6rem;font-weight:700;color:#1a6fc4">{{ number_format($totalPointsIssued ?? 0) }}</div></div></div>
        <div class="col-6"><div class="card rc text-center py-3"><div class="text-muted small mb-1">{{ __('Points redeemed') }}</div><div style="font-size:1.6rem;font-weight:700;color:#28a745">{{ number_format($totalPointsRedeemed ?? 0) }}</div></div></div>
    </div>
    <div class="card rc">
        <div class="card-header bg-transparent"><h5 class="mb-0 font-weight-700"><i class="fas fa-question-circle text-info mr-1"></i>{{ __('How It Works') }}</h5></div>
        <div class="card-body" style="font-size:.85rem">
            <div class="d-flex align-items-start mb-2" style="gap:.6rem"><div class="step-num">1</div><div><strong>{{ __('Appointment marked Complete') }}</strong><br><span class="text-muted">{{ __('Points automatically awarded to patient.') }}</span></div></div>
            <div class="d-flex align-items-start mb-2" style="gap:.6rem"><div class="step-num">2</div><div><strong>{{ __('Redeem on an invoice') }}</strong><br><span class="text-muted">{{ __('Enter points on any draft/issued invoice. 10 pts = ₪1 discount.') }}</span></div></div>
            <div class="d-flex align-items-start" style="gap:.6rem"><div class="step-num">3</div><div><strong>{{ __('Auto-expiry monthly') }}</strong><br><span class="text-muted">{{ __('Points older than 365 days are expired by the scheduler.') }}</span></div></div>
        </div>
    </div>
</div>
</div>

{{-- Recent transactions --}}
<div class="card rc mb-3">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
        <h4 class="card-title mb-0"><i class="fas fa-history text-secondary mr-2"></i>{{ __('Recent Transactions') }}</h4>
        <a href="{{ route('reward_transactions.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('View All') }}</a>
    </div>
    <div class="card-body p-0">
    @if(isset($recentTransactions) && $recentTransactions->count())
    <table class="table table-hover mb-0">
        <thead class="thead-light"><tr><th>{{ __('Patient') }}</th><th>{{ __('Type') }}</th><th class="text-right">{{ __('Points') }}</th><th class="text-right">{{ __('Balance After') }}</th><th>{{ __('Notes') }}</th><th>{{ __('Date') }}</th></tr></thead>
        <tbody>
        @foreach($recentTransactions as $tx)
        <tr>
            <td><a href="{{ route('patients.show',$tx->patient_id) }}" class="font-weight-600">{{ $tx->patient?->name }}</a></td>
            <td>@if($tx->type==='earn')<span class="badge badge-success">Earned</span>@elseif($tx->type==='redeem')<span class="badge badge-warning">Redeemed</span>@else<span class="badge badge-secondary">Adjusted</span>@endif</td>
            <td class="text-right font-weight-700 {{ $tx->points>0?'text-success':'text-danger' }}">{{ $tx->points>0?'+':'' }}{{ number_format($tx->points) }}</td>
            <td class="text-right text-muted">{{ number_format($tx->balance_after) }}</td>
            <td class="small text-muted">{{ Str::limit($tx->notes,50) }}</td>
            <td class="small text-muted">{{ $tx->created_at?->diffForHumans() }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @else
    <div class="p-3 text-center text-muted small">{{ __('No transactions yet') }}</div>
    @endif
    </div>
</div>

</div>
@stop
