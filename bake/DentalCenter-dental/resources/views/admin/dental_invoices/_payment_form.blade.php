{{-- resources/views/admin/dental_invoices/_payment_form.blade.php --}}
<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">
            <i class="fas fa-plus-circle text-success mr-1"></i>
            {{ __('Record Payment') }}
        </h4>
    </div>
    <div class="card-body">
        <div class="mb-3 p-3 rounded" style="background:#f0fdf4;border:.5px solid #bbf7d0;">
            <div class="d-flex justify-content-between">
                <span class="small font-weight-bold text-success">{{ __('Outstanding') }}</span>
                <span class="font-weight-bold text-success" style="font-size:1.1rem;">
                    {{ number_format($invoice->remaining_balance, 2) }} {{ $invoice->currency }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('dental_invoices.add-payment', $invoice->id) }}">
            @csrf

            <div class="form-group">
                <label class="form-label small font-weight-bold">{{ __('Amount') }} <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" name="amount" class="form-control"
                           step="0.01" min="0.01" max="{{ $invoice->remaining_balance }}"
                           value="{{ old('amount', $invoice->remaining_balance) }}" required>
                    <div class="input-group-append">
                        <span class="input-group-text">{{ $invoice->currency }}</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label small font-weight-bold">{{ __('Payment Date') }} <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control"
                       value="{{ old('payment_date', now()->toDateString()) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label small font-weight-bold">{{ __('Method') }} <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap" style="gap:.4rem;">
                    @foreach(\App\Models\DentalPayment::METHODS as $method)
                    <label class="d-flex align-items-center p-2 rounded"
                           style="border:.5px solid #e2e8f0;cursor:pointer;font-size:.83rem;gap:.4rem;flex:1;min-width:80px;transition:all .15s;"
                           onclick="this.style.borderColor='#1a6fc4';this.style.background='#eff6ff';">
                        <input type="radio" name="method" value="{{ $method }}"
                               {{ old('method', 'cash') === $method ? 'checked' : '' }}
                               style="accent-color:#1a6fc4;">
                        {{ ucfirst(str_replace('_', ' ', $method)) }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label small font-weight-bold">{{ __('Reference / Receipt #') }}</label>
                <input type="text" name="reference" class="form-control form-control-sm"
                       placeholder="{{ __('Transaction ID, check #, etc.') }}"
                       value="{{ old('reference') }}">
            </div>

            <div class="form-group">
                <label class="form-label small font-weight-bold">{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control form-control-sm" rows="2"
                          placeholder="{{ __('Optional notes about this payment') }}">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success btn-block">
                <i class="fas fa-check mr-1"></i>{{ __('Record Payment') }}
            </button>
        </form>
    </div>
</div>
