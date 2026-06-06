@extends('layoutes.admin.mastar')
@section('title', __('Edit Invoice') . ' ' . $invoice->invoice_number)

@section('bredcrumb')
<div class="page-title">
    <div class="row">
        <div class="col-6"><h3>{{ __('Edit Invoice') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('dental_invoices.index') }}">{{ __('Invoices') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dental_invoices.show', $invoice->id) }}">{{ $invoice->invoice_number }}</a></li>
                <li class="breadcrumb-item active">{{ __('Edit') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    @include('includes.errors')

    @if($invoice->status !== 'draft')
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        {{ __('Only draft invoices can be edited. This invoice is') }} <strong>{{ $invoice->status }}</strong>.
        <a href="{{ route('dental_invoices.show', $invoice->id) }}" class="alert-link ml-2">{{ __('Go back') }}</a>
    </div>
    @else

    <form method="POST" action="{{ route('dental_invoices.update', $invoice->id) }}" id="invoiceForm">
        @csrf @method('PUT')
        <div class="row">

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h4 class="card-title mb-0">{{ __('Invoice Details') }}</h4></div>
                    <div class="card-body">

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Patient') }}</label>
                            <div class="form-control-plaintext font-weight-bold">
                                {{ $invoice->patient?->name }}
                            </div>
                            <input type="hidden" name="patient_id" value="{{ $invoice->patient_id }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Currency') }}</label>
                            <select name="currency" class="form-control">
                                <option value="ILS" {{ $invoice->currency === 'ILS' ? 'selected' : '' }}>ILS</option>
                                <option value="USD" {{ $invoice->currency === 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="JOD" {{ $invoice->currency === 'JOD' ? 'selected' : '' }}>JOD</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Due Date') }}</label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ $invoice->due_date?->format('Y-m-d') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Discount') }}</label>
                            <input type="number" name="discount_amount" id="discountInput" class="form-control"
                                   step="0.01" min="0" value="{{ $invoice->discount_amount }}"
                                   oninput="recalc()">
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Tax') }}</label>
                            <input type="number" name="tax_amount" id="taxInput" class="form-control"
                                   step="0.01" min="0" value="{{ $invoice->tax_amount }}"
                                   oninput="recalc()">
                        </div>

                        <div class="form-group">
                            <label class="form-label small font-weight-bold">{{ __('Notes') }}</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="3">{{ $invoice->notes }}</textarea>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-1"></i>{{ __('Save Changes') }}
                        </button>
                        <a href="{{ route('dental_invoices.show', $invoice->id) }}"
                           class="btn btn-outline-secondary btn-block btn-sm mt-1">{{ __('Cancel') }}</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">{{ __('Line Items') }}</h4>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow()">
                            <i class="fas fa-plus mr-1"></i>{{ __('Add Row') }}
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{ __('Description') }}</th>
                                    <th style="width:60px;">{{ __('Qty') }}</th>
                                    <th style="width:110px;">{{ __('Price') }}</th>
                                    <th style="width:100px;">{{ __('Discount') }}</th>
                                    <th style="width:110px;">{{ __('Total') }}</th>
                                    <th style="width:40px;"></th>
                                </tr>
                            </thead>
                            <tbody id="lineItemsBody"></tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <select id="serviceQuickAdd" class="form-control form-control-sm d-inline-block" style="max-width:250px;">
                            <option value="">{{ __('Quick-add service...') }}</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}" data-title="{{ $service->title }}" data-price="{{ $service->price ?? 0 }}">
                                {{ $service->title }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-primary ml-1" onclick="addFromService()">
                            <i class="fas fa-plus mr-1"></i>{{ __('Add') }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>

    @endif
</div>
@stop

@section('scripts')
<script>
var rowCount = 0;
var existingItems = @json($invoice->items);

function addRow(desc, qty, price, discount, serviceId) {
    desc = desc || ''; qty = qty || 1; price = price || ''; discount = discount || 0; serviceId = serviceId || '';
    var i = rowCount++;
    var row = '<tr id="row_'+i+'">' +
        '<td><input type="hidden" name="items['+i+'][service_id]" value="'+serviceId+'">' +
        '<input type="text" name="items['+i+'][description]" class="form-control form-control-sm" value="'+desc+'" required></td>' +
        '<td><input type="number" name="items['+i+'][quantity]" class="form-control form-control-sm item-qty" value="'+qty+'" min="1" oninput="calcRow('+i+')" style="width:60px;"></td>' +
        '<td><input type="number" name="items['+i+'][unit_price]" class="form-control form-control-sm item-price" value="'+price+'" step="0.01" min="0" oninput="calcRow('+i+')"></td>' +
        '<td><input type="number" name="items['+i+'][discount]" class="form-control form-control-sm item-disc" value="'+discount+'" step="0.01" min="0" oninput="calcRow('+i+')"></td>' +
        '<td><span class="font-weight-bold item-total" id="total_'+i+'">0.00</span></td>' +
        '<td><button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="removeRow('+i+')"><i class="fas fa-times"></i></button></td>' +
        '</tr>';
    document.getElementById('lineItemsBody').insertAdjacentHTML('beforeend', row);
    calcRow(i);
}
function removeRow(i) { var r=document.getElementById('row_'+i); if(r) r.remove(); recalc(); }
function calcRow(i) {
    var row=document.getElementById('row_'+i); if(!row) return;
    var qty=parseFloat(row.querySelector('.item-qty').value)||0;
    var price=parseFloat(row.querySelector('.item-price').value)||0;
    var disc=parseFloat(row.querySelector('.item-disc').value)||0;
    row.querySelector('#total_'+i).textContent=Math.max(0,(qty*price)-disc).toFixed(2);
    recalc();
}
function recalc() {
    var sub=0;
    document.querySelectorAll('.item-total').forEach(function(el){sub+=parseFloat(el.textContent)||0;});
}
function addFromService() {
    var sel=document.getElementById('serviceQuickAdd');
    var opt=sel.options[sel.selectedIndex];
    if(!opt.value) return;
    addRow(opt.dataset.title,1,opt.dataset.price,0,opt.value);
    sel.value='';
}

// Load existing items
existingItems.forEach(function(item) {
    addRow(item.description, item.quantity, item.unit_price, item.discount, item.service_id);
});
if (existingItems.length === 0) addRow();
</script>
@stop
