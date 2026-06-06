@extends('layoutes.admin.mastar')
@section('title', __('Invoice') . ' ' . $invoice->invoice_number)

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6">
            <h3>{{ $invoice->invoice_number }}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('dental_invoices.index') }}">{{ __('Invoices') }}</a></li>
                <li class="breadcrumb-item active">{{ $invoice->invoice_number }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.info-row{display:flex;padding:7px 0;border-bottom:.5px solid #f0f4f8;font-size:.87rem;}
.info-row:last-child{border-bottom:none;}
.info-label{width:130px;flex-shrink:0;font-weight:600;color:#64748b;font-size:.78rem;}
.info-value{flex:1;color:#1e293b;}
.status-pill{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:600;}
.pill-draft{background:#f1f5f9;color:#475569;}
.pill-issued{background:#dbeafe;color:#1e40af;}
.pill-partially_paid{background:#fef3c7;color:#92400e;}
.pill-paid{background:#dcfce7;color:#166534;}
.pill-cancelled{background:#fee2e2;color:#991b1b;}
.line-table th{background:#f8fafc;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;padding:.7rem 1rem;border-bottom:.5px solid #e2e8f0;}
.line-table td{padding:.8rem 1rem;border-bottom:.5px solid #f0f4f8;font-size:.87rem;vertical-align:middle;}
.total-row{background:#f8fafc;font-weight:700;}
.balance-row{background:#fff8f8;}
.paid-row{background:#f0fdf4;}
.progress-track{height:8px;background:#e2e8f0;border-radius:10px;overflow:hidden;}
.progress-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,#1a6fc4,#22c55e);transition:width .5s ease;}
.payment-method-icon{width:28px;height:28px;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;font-size:.78rem;}
</style>
@stop

@section('content')
<div class="container-fluid">
    @include('includes.errors')

    <div class="row">

        {{-- ── Left: Invoice details ─────────────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Invoice header card --}}
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="gap:.6rem;">
                        <h4 class="card-title mb-0">{{ $invoice->invoice_number }}</h4>
                        <span class="status-pill pill-{{ $invoice->status }}">
                            {{ ucwords(str_replace('_', ' ', $invoice->status)) }}
                        </span>
                    </div>
                    <div class="d-flex" style="gap:.4rem;">
                        <a href="{{ route('dental_invoices.pdf', $invoice->id) }}"
                           target="_blank" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-file-pdf mr-1"></i>{{ __('Download PDF') }}
                        </a>
                        @if($invoice->status === 'draft')
                        @can('update_dental_invoices')
                        <form method="POST" action="{{ route('dental_invoices.issue', $invoice->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-paper-plane mr-1"></i>{{ __('Issue Invoice') }}
                            </button>
                        </form>
                        @endcan
                        @endif
                        @if(!in_array($invoice->status, ['paid','cancelled']))
                        @can('update_dental_invoices')
                        <form method="POST" action="{{ route('dental_invoices.cancel', $invoice->id) }}"
                              onsubmit="return confirm('{{ __('Cancel this invoice?') }}')">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">{{ __('Cancel') }}</button>
                        </form>
                        @endcan
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    {{-- Patient + invoice info --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="info-label">{{ __('Patient') }}</span>
                                <span class="info-value font-weight-bold">{{ $invoice->patient?->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">{{ __('Phone') }}</span>
                                <span class="info-value">{{ $invoice->patient?->phone }}</span>
                            </div>
                            @if($invoice->appointment)
                            <div class="info-row">
                                <span class="info-label">{{ __('Appointment') }}</span>
                                <span class="info-value">
                                    {{ $invoice->appointment->date?->format('d M Y') }}
                                    @if($invoice->appointment->doctor)
                                    — {{ $invoice->appointment->doctor->name }}
                                    @endif
                                </span>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="info-label">{{ __('Invoice Date') }}</span>
                                <span class="info-value">{{ $invoice->created_at->format('d M Y') }}</span>
                            </div>
                            @if($invoice->due_date)
                            <div class="info-row">
                                <span class="info-label">{{ __('Due Date') }}</span>
                                <span class="info-value {{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-danger font-weight-bold' : '' }}">
                                    {{ $invoice->due_date->format('d M Y') }}
                                </span>
                            </div>
                            @endif
                            <div class="info-row">
                                <span class="info-label">{{ __('Created by') }}</span>
                                <span class="info-value">{{ $invoice->createdBy?->name ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Line items --}}
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Services / Line Items') }}</h4></div>
                <div class="card-body p-0">
                    <table class="table line-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Description') }}</th>
                                <th class="text-center">{{ __('Qty') }}</th>
                                <th class="text-right">{{ __('Unit Price') }}</th>
                                <th class="text-right">{{ __('Discount') }}</th>
                                <th class="text-right">{{ __('Total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                            <tr>
                                <td>
                                    <div class="font-weight-bold" style="font-size:.88rem;">{{ $item->description }}</div>
                                    @if($item->service)
                                    <div class="small text-muted">{{ $item->service->title }}</div>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-right text-muted">
                                    {{ $item->discount > 0 ? '— ' . number_format($item->discount, 2) : '—' }}
                                </td>
                                <td class="text-right font-weight-bold">{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="4" class="text-right">{{ __('Subtotal') }}</td>
                                <td class="text-right">{{ number_format($invoice->subtotal, 2) }}</td>
                            </tr>
                            @if($invoice->discount_amount > 0)
                            <tr>
                                <td colspan="4" class="text-right text-muted">{{ __('Discount') }}</td>
                                <td class="text-right text-muted">— {{ number_format($invoice->discount_amount, 2) }}</td>
                            </tr>
                            @endif
                            @if($invoice->tax_amount > 0)
                            <tr>
                                <td colspan="4" class="text-right text-muted">{{ __('Tax') }}</td>
                                <td class="text-right text-muted">{{ number_format($invoice->tax_amount, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="total-row">
                                <td colspan="4" class="text-right">{{ __('Total') }}</td>
                                <td class="text-right" style="font-size:1rem;">
                                    {{ number_format($invoice->total, 2) }}
                                    <small class="text-muted">{{ $invoice->currency }}</small>
                                </td>
                            </tr>
                            <tr class="paid-row">
                                <td colspan="4" class="text-right text-success">{{ __('Paid') }}</td>
                                <td class="text-right text-success font-weight-bold">
                                    {{ number_format($invoice->paid_amount, 2) }}
                                </td>
                            </tr>
                            <tr class="balance-row">
                                <td colspan="4" class="text-right font-weight-bold">{{ __('Remaining Balance') }}</td>
                                <td class="text-right font-weight-bold {{ $invoice->remaining_balance > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($invoice->remaining_balance, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                {{-- Payment progress bar --}}
                @if($invoice->total > 0)
                <div class="card-footer py-2">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>{{ __('Payment progress') }}</span>
                        <span>{{ round(($invoice->paid_amount / $invoice->total) * 100) }}%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill"
                             style="width:{{ min(100, round(($invoice->paid_amount / $invoice->total) * 100)) }}%;">
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Payment history --}}
            @if($invoice->payments->isNotEmpty())
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="card-title mb-0">{{ __('Payment History') }}</h4>
                    <span class="badge badge-success">{{ $invoice->payments->count() }} {{ __('payments') }}</span>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Amount') }}</th>
                                <th>{{ __('Method') }}</th>
                                <th>{{ __('Reference') }}</th>
                                <th>{{ __('Received by') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                <td class="font-weight-bold text-success">
                                    {{ number_format($payment->amount, 2) }} {{ $invoice->currency }}
                                </td>
                                <td>
                                    <span class="payment-method-icon" style="background:#f1f5f9;color:#64748b;">
                                        <i class="fas {{ $payment->method_icon }}"></i>
                                    </span>
                                    <span class="ml-1 small">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</span>
                                </td>
                                <td class="small text-muted">{{ $payment->reference ?? '—' }}</td>
                                <td class="small">{{ $payment->receivedBy?->name ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Right: Payment + Actions ──────────────────────────────────── --}}
        <div class="col-lg-4">


            {{-- Redeem reward points --}}
            @if($invoice->patient && $invoice->patient->total_points > 0 && !in_array($invoice->status, ['paid','cancelled']))
            @can('update_dental_invoices')
            <div class="card border-warning" style="border-radius:10px;overflow:hidden">
                <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-2">
                    <h5 class="mb-0 font-weight-700 text-warning">
                        <i class="fas fa-gift mr-1"></i>
                        {{ __('Redeem Reward Points') }}
                    </h5>
                    <span class="badge badge-warning badge-pill" style="font-size:.85rem">
                        {{ number_format($invoice->patient->total_points) }} {{ __('pts available') }}
                        &nbsp;≈&nbsp;
                        {{ $invoice->patient->total_points / 10 }} {{ $invoice->currency }}
                    </span>
                </div>
                <div class="card-body py-3">
                    <form method="POST"
                          action="{{ route('dental_invoices.redeem_points', $invoice->id) }}"
                          class="form-inline" style="gap:.5rem">
                        @csrf
                        <div class="form-group mr-2">
                            <label class="mr-2 small font-weight-600">{{ __('Points to redeem') }}</label>
                            <input type="number"
                                   name="points_to_redeem"
                                   class="form-control form-control-sm"
                                   style="width:120px"
                                   min="10"
                                   max="{{ $invoice->patient->total_points }}"
                                   step="10"
                                   placeholder="e.g. 100"
                                   oninput="document.getElementById('redeemPreview').textContent = (this.value / 10).toFixed(2) + ' {{ $invoice->currency }}'">
                        </div>
                        <span class="mr-2 small text-muted">
                            {{ __('Discount:') }}
                            <strong id="redeemPreview" class="text-success">0.00 {{ $invoice->currency }}</strong>
                        </span>
                        <button type="submit" class="btn btn-sm btn-warning font-weight-600"
                                onclick="return confirm('{{ __('Apply this points redemption to the invoice?') }}')">
                            <i class="fas fa-check mr-1"></i>{{ __('Apply Discount') }}
                        </button>
                    </form>
                    <p class="text-muted small mb-0 mt-2">
                        {{ __('10 points = 1 :currency discount on this invoice.', ['currency' => $invoice->currency]) }}
                    </p>
                </div>
            </div>
            @endcan
            @endif

            {{-- Record payment --}}
            @if(!in_array($invoice->status, ['paid','cancelled','draft']))
            @can('update_dental_invoices')
            @include('admin.dental_invoices._payment_form')
            @endcan
            @endif

            {{-- Notes --}}
            @if($invoice->notes)
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Notes') }}</h4></div>
                <div class="card-body">
                    <p class="mb-0" style="font-size:.87rem;color:#475569;">{{ $invoice->notes }}</p>
                </div>
            </div>
            @endif

            {{-- Quick links --}}
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Quick Links') }}</h4></div>
                <div class="card-body">
                    @if($invoice->patient)
                    <a href="{{ route('patients.edit', $invoice->patient->id) }}"
                       class="btn btn-outline-primary btn-block btn-sm mb-1">
                        <i class="fas fa-user mr-1"></i>{{ __('View Patient') }}
                    </a>
                    @endif
                    @if($invoice->appointment)
                    <a href="{{ route('appointments.edit', $invoice->appointment->id) }}"
                       class="btn btn-outline-secondary btn-block btn-sm mb-1">
                        <i class="fas fa-calendar mr-1"></i>{{ __('View Appointment') }}
                    </a>
                    @endif
                    <a href="{{ route('dental_invoices.pdf', $invoice->id) }}"
                       target="_blank" class="btn btn-outline-danger btn-block btn-sm">
                        <i class="fas fa-file-pdf mr-1"></i>{{ __('Download PDF') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@stop
