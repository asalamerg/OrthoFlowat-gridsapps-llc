@extends('layoutes.admin.mastar')
@section('title', __('New Dental Invoice'))

@section('bredcrumb')
<div class="page-title">
    <div class="row">
        <div class="col-6"><h3>{{ __('New Invoice') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('dental_invoices.index') }}">{{ __('Invoices') }}</a></li>
                <li class="breadcrumb-item active">{{ __('New') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    @include('includes.errors')
    <form method="POST" action="{{ route('dental_invoices.store') }}" id="invoiceForm">
        @csrf
        <div class="row">

            {{-- ── Left: Patient + settings ──────────────────────────────── --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h4 class="card-title mb-0">{{ __('Invoice Details') }}</h4></div>
                    <div class="card-body">

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Patient') }} <span class="text-danger">*</span></label>
                            <select name="patient_id" class="form-control" required>
                                <option value="">{{ __('Select patient...') }}</option>
                                @foreach($patients as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('patient_id', $patient?->id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} — {{ $p->phone }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Currency') }}</label>
                            <select name="currency" class="form-control">
                                <option value="ILS" {{ old('currency','ILS') == 'ILS' ? 'selected' : '' }}>ILS — Israeli Shekel</option>
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD — US Dollar</option>
                                <option value="JOD" {{ old('currency') == 'JOD' ? 'selected' : '' }}>JOD — Jordanian Dinar</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Due Date') }}</label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ old('due_date') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Discount') }}</label>
                            <div class="input-group">
                                <input type="number" name="discount_amount" id="discountInput"
                                       class="form-control" step="0.01" min="0" value="{{ old('discount_amount', 0) }}"
                                       oninput="recalc()">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="currencyLabel">ILS</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Tax') }}</label>
                            <div class="input-group">
                                <input type="number" name="tax_amount" id="taxInput"
                                       class="form-control" step="0.01" min="0" value="{{ old('tax_amount', 0) }}"
                                       oninput="recalc()">
                                <div class="input-group-append">
                                    <span class="input-group-text">ILS</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Notes') }}</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="3"
                                      placeholder="{{ __('Optional invoice notes...') }}">{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Totals summary --}}
                <div class="card">
                    <div class="card-header"><h4 class="card-title mb-0">{{ __('Summary') }}</h4></div>
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span class="text-muted">{{ __('Subtotal') }}</span>
                            <span id="summSubtotal" class="font-weight-bold">0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small">
                            <span class="text-muted">{{ __('Discount') }}</span>
                            <span id="summDiscount" class="text-muted">— 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">{{ __('Tax') }}</span>
                            <span id="summTax" class="text-muted">0.00</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">{{ __('Total') }}</span>
                            <span id="summTotal" class="font-weight-bold" style="font-size:1.1rem;color:#1a6fc4;">0.00</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-1"></i>{{ __('Create Invoice') }}
                        </button>
                        <a href="{{ route('dental_invoices.index') }}" class="btn btn-outline-secondary btn-block btn-sm mt-1">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── Right: Line items ─────────────────────────────────────── --}}
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">{{ __('Line Items') }}</h4>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow()">
                            <i class="fas fa-plus mr-1"></i>{{ __('Add Row') }}
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0" id="lineItemsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th style="min-width:220px;">{{ __('Description') }}</th>
                                    <th style="width:60px;">{{ __('Qty') }}</th>
                                    <th style="width:110px;">{{ __('Price') }}</th>
                                    <th style="width:100px;">{{ __('Discount') }}</th>
                                    <th style="width:110px;">{{ __('Total') }}</th>
                                    <th style="width:40px;"></th>
                                </tr>
                            </thead>
                            <tbody id="lineItemsBody">
                                {{-- Rows injected by JS --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        {{-- Service quick-add dropdown --}}
                        <div class="d-flex align-items-center" style="gap:.5rem;">
                            <select id="serviceQuickAdd" class="form-control form-control-sm" style="max-width:280px;">
                                <option value="">{{ __('Quick-add a service...') }}</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                        data-title="{{ $service->title }}"
                                        data-price="{{ $service->price ?? 0 }}"
                                        data-duration="{{ $service->duration_minutes ?? '' }}">
                                    {{ $service->title }}
                                    @if($service->price) — {{ number_format($service->price, 2) }} ILS @endif
                                </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFromService()">
                                <i class="fas fa-plus mr-1"></i>{{ __('Add') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
var rowCount = 0;

function addRow(desc, qty, price, discount, serviceId) {
    desc     = desc     || '';
    qty      = qty      || 1;
    price    = price    || '';
    discount = discount || 0;
    serviceId = serviceId || '';

    var i = rowCount++;
    var row = '<tr id="row_' + i + '">' +
        '<td>' +
            '<input type="hidden" name="items[' + i + '][service_id]" value="' + serviceId + '">' +
            '<input type="text" name="items[' + i + '][description]" class="form-control form-control-sm" ' +
                   'value="' + desc + '" placeholder="{{ __('Description...') }}" required>' +
        '</td>' +
        '<td>' +
            '<input type="number" name="items[' + i + '][quantity]" class="form-control form-control-sm item-qty" ' +
                   'value="' + qty + '" min="1" oninput="calcRow(' + i + ')" style="width:60px;">' +
        '</td>' +
        '<td>' +
            '<input type="number" name="items[' + i + '][unit_price]" class="form-control form-control-sm item-price" ' +
                   'value="' + price + '" step="0.01" min="0" placeholder="0.00" oninput="calcRow(' + i + ')">' +
        '</td>' +
        '<td>' +
            '<input type="number" name="items[' + i + '][discount]" class="form-control form-control-sm item-disc" ' +
                   'value="' + discount + '" step="0.01" min="0" placeholder="0.00" oninput="calcRow(' + i + ')">' +
        '</td>' +
        '<td>' +
            '<span class="font-weight-bold item-total" id="total_' + i + '">0.00</span>' +
        '</td>' +
        '<td>' +
            '<button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="removeRow(' + i + ')">' +
                '<i class="fas fa-times"></i>' +
            '</button>' +
        '</td>' +
    '</tr>';

    document.getElementById('lineItemsBody').insertAdjacentHTML('beforeend', row);
    calcRow(i);
}

function removeRow(i) {
    var row = document.getElementById('row_' + i);
    if (row) row.remove();
    recalc();
}

function calcRow(i) {
    var row    = document.getElementById('row_' + i);
    if (!row) return;
    var qty    = parseFloat(row.querySelector('.item-qty').value)   || 0;
    var price  = parseFloat(row.querySelector('.item-price').value) || 0;
    var disc   = parseFloat(row.querySelector('.item-disc').value)  || 0;
    var total  = Math.max(0, (qty * price) - disc);
    row.querySelector('#total_' + i).textContent = total.toFixed(2);
    recalc();
}

function recalc() {
    var subtotal = 0;
    document.querySelectorAll('.item-total').forEach(function(el) {
        subtotal += parseFloat(el.textContent) || 0;
    });
    var discount = parseFloat(document.getElementById('discountInput').value) || 0;
    var tax      = parseFloat(document.getElementById('taxInput').value)      || 0;
    var total    = Math.max(0, subtotal - discount + tax);

    document.getElementById('summSubtotal').textContent = subtotal.toFixed(2);
    document.getElementById('summDiscount').textContent = '— ' + discount.toFixed(2);
    document.getElementById('summTax').textContent      = tax.toFixed(2);
    document.getElementById('summTotal').textContent    = total.toFixed(2);
}

function addFromService() {
    var sel  = document.getElementById('serviceQuickAdd');
    var opt  = sel.options[sel.selectedIndex];
    if (!opt.value) return;
    addRow(opt.dataset.title, 1, opt.dataset.price, 0, opt.value);
    sel.value = '';
}

// Start with one empty row
addRow();

// Sync currency label
document.querySelector('[name="currency"]').addEventListener('change', function() {
    document.getElementById('currencyLabel').textContent = this.value;
});
</script>
@stop
