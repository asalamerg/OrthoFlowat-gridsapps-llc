@extends('layoutes.admin.mastar')
@section('title', __('Dental Invoices'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Dental Invoices') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Invoices') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.rev-card{border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:14px;}
.rev-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.rev-val{font-size:1.4rem;font-weight:700;line-height:1;color:#1e293b;}
.rev-lbl{font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;margin-top:2px;}
.status-pill{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:.72rem;font-weight:600;}
.pill-draft{background:#f1f5f9;color:#475569;}
.pill-issued{background:#dbeafe;color:#1e40af;}
.pill-partially_paid{background:#fef3c7;color:#92400e;}
.pill-paid{background:#dcfce7;color:#166534;}
.pill-cancelled{background:#fee2e2;color:#991b1b;}
.progress-bar-mini{height:4px;background:#e2e8f0;border-radius:4px;overflow:hidden;margin-top:3px;}
.progress-bar-mini-fill{height:100%;border-radius:4px;background:linear-gradient(90deg,#1a6fc4,#00c7b1);}
</style>
@stop

@section('content')
<div class="container-fluid">

    {{-- Revenue summary --}}
    <div class="row mb-2">
        <div class="col-md-4 my-1">
            <div class="card mb-0">
                <div class="rev-card">
                    <div class="rev-icon" style="background:#dbeafe;">
                        <i class="fas fa-file-invoice-dollar" style="color:#1a6fc4;"></i>
                    </div>
                    <div>
                        <div class="rev-val">{{ number_format($summary['total_issued'], 2) }} <small style="font-size:.8rem;color:#94a3b8;">ILS</small></div>
                        <div class="rev-lbl">{{ __('Total Invoiced') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 my-1">
            <div class="card mb-0">
                <div class="rev-card">
                    <div class="rev-icon" style="background:#dcfce7;">
                        <i class="fas fa-check-circle" style="color:#16a34a;"></i>
                    </div>
                    <div>
                        <div class="rev-val">{{ number_format($summary['total_paid'], 2) }} <small style="font-size:.8rem;color:#94a3b8;">ILS</small></div>
                        <div class="rev-lbl">{{ __('Total Collected') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 my-1">
            <div class="card mb-0">
                <div class="rev-card">
                    <div class="rev-icon" style="background:#fee2e2;">
                        <i class="fas fa-hourglass-half" style="color:#dc2626;"></i>
                    </div>
                    <div>
                        <div class="rev-val">{{ number_format($summary['total_pending'], 2) }} <small style="font-size:.8rem;color:#94a3b8;">ILS</small></div>
                        <div class="rev-lbl">{{ __('Outstanding') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-1">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('dental_invoices.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="{{ __('Invoice # or patient name...') }}" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">{{ __('All statuses') }}</option>
                        @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $st)) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="{{ request('date_from') }}" placeholder="{{ __('From') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="{{ request('date_to') }}" placeholder="{{ __('To') }}">
                </div>
                <div class="col-md-3 d-flex" style="gap:.4rem;">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fas fa-search mr-1"></i>{{ __('Filter') }}
                    </button>
                    <a href="{{ route('dental_invoices.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                        {{ __('Reset') }}
                    </a>
                    @can('create_dental_invoices')
                    <a href="{{ route('dental_invoices.create') }}" class="btn btn-primary btn-sm px-3 ml-auto">
                        <i class="fas fa-plus mr-1"></i>{{ __('New Invoice') }}
                    </a>
                    @endcan
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h4 class="card-title mb-0">{{ __('Invoices') }}
                <span class="badge badge-primary ml-1">{{ $invoices->total() }}</span>
            </h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>{{ __('Invoice #') }}</th>
                            <th>{{ __('Patient') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Paid') }}</th>
                            <th>{{ __('Balance') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td class="font-weight-bold" style="font-size:.88rem;">
                                <a href="{{ route('dental_invoices.show', $invoice->id) }}">
                                    {{ $invoice->invoice_number }}
                                </a>
                            </td>
                            <td>
                                <div class="font-weight-bold" style="font-size:.88rem;">
                                    {{ $invoice->patient?->name ?? '—' }}
                                </div>
                                <div class="small text-muted">{{ $invoice->patient?->phone }}</div>
                            </td>
                            <td class="font-weight-bold">
                                {{ number_format($invoice->total, 2) }}
                                <small class="text-muted">{{ $invoice->currency }}</small>
                            </td>
                            <td class="text-success font-weight-bold">
                                {{ number_format($invoice->paid_amount, 2) }}
                            </td>
                            <td>
                                @php $balance = $invoice->remaining_balance; @endphp
                                <span class="{{ $balance > 0 ? 'text-danger font-weight-bold' : 'text-muted' }}">
                                    {{ number_format($balance, 2) }}
                                </span>
                                @if($invoice->total > 0)
                                <div class="progress-bar-mini" style="width:80px;">
                                    <div class="progress-bar-mini-fill"
                                         style="width:{{ min(100, round(($invoice->paid_amount / $invoice->total) * 100)) }}%;"></div>
                                </div>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill pill-{{ $invoice->status }}">
                                    {{ ucwords(str_replace('_', ' ', $invoice->status)) }}
                                </span>
                            </td>
                            <td class="small text-muted">
                                {{ $invoice->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex" style="gap:.3rem;">
                                    <a href="{{ route('dental_invoices.show', $invoice->id) }}"
                                       class="btn btn-sm btn-flat-secondary" title="{{ __('View') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('dental_invoices.pdf', $invoice->id) }}"
                                       class="btn btn-sm btn-flat-secondary" title="{{ __('PDF') }}" target="_blank">
                                        <i class="fas fa-file-pdf text-danger"></i>
                                    </a>
                                    @can('update_dental_invoices')
                                    @if($invoice->status === 'draft')
                                    <a href="{{ route('dental_invoices.edit', $invoice->id) }}"
                                       class="btn btn-sm btn-flat-secondary" title="{{ __('Edit') }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @endcan
                                    @can('delete_dental_invoices')
                                    <form id="Row{{ $invoice->id }}" method="POST"
                                          action="{{ route('dental_invoices.destroy', $invoice->id) }}" style="display:none;">
                                        @csrf @method('DELETE')
                                    </form>
                                    <button class="btn btn-sm btn-flat-secondary text-danger remove_record"
                                            id="{{ $invoice->id }}" title="{{ __('Delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-file-invoice fa-2x mb-2 d-block"></i>
                                {{ __('No invoices found.') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($invoices->hasPages())
        <div class="card-footer">{{ $invoices->links() }}</div>
        @endif
    </div>

</div>
@stop

@push('vendor-scripts')
    @include('includes.notify.delete')
@endpush
