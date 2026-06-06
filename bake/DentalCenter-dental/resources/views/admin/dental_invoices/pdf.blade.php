<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>{{ $invoice->invoice_number }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'DejaVu Sans', Arial, sans-serif;
    font-size: 12px;
    color: #1e293b;
    background: #fff;
    padding: 30px;
    direction: rtl;
  }
  /* ── Header ── */
  .header { display: table; width: 100%; margin-bottom: 28px; border-bottom: 2px solid #1a6fc4; padding-bottom: 16px; }
  .header-left  { display: table-cell; width: 50%; vertical-align: middle; }
  .header-right { display: table-cell; width: 50%; vertical-align: middle; text-align: left; }
  .clinic-name { font-size: 18px; font-weight: 700; color: #1a6fc4; }
  .clinic-sub  { font-size: 11px; color: #64748b; margin-top: 2px; }
  .invoice-num { font-size: 22px; font-weight: 800; color: #1e293b; }
  .invoice-date { font-size: 11px; color: #64748b; margin-top: 4px; }
  /* ── Status badge ── */
  .status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    margin-top: 6px;
    background: #dbeafe;
    color: #1e40af;
  }
  .status-paid { background: #dcfce7; color: #166534; }
  /* ── Parties ── */
  .parties { display: table; width: 100%; margin-bottom: 22px; }
  .party { display: table-cell; width: 50%; vertical-align: top; padding: 12px 14px; background: #f8fafc; border-radius: 8px; }
  .party-spacer { display: table-cell; width: 20px; }
  .party-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: #94a3b8; margin-bottom: 6px; }
  .party-name  { font-size: 13px; font-weight: 700; color: #1e293b; }
  .party-info  { font-size: 11px; color: #64748b; margin-top: 3px; line-height: 1.5; }
  /* ── Table ── */
  .items-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
  .items-table th {
    background: #1a6fc4;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 8px 10px;
    text-align: right;
  }
  .items-table th:first-child { border-radius: 0 6px 6px 0; }
  .items-table th:last-child  { border-radius: 6px 0 0 6px; text-align: left; }
  .items-table td { padding: 9px 10px; border-bottom: 1px solid #f0f4f8; font-size: 11px; vertical-align: middle; }
  .items-table tr:nth-child(even) td { background: #f8fafc; }
  .items-table .num { text-align: left; }
  /* ── Totals ── */
  .totals { width: 280px; margin-left: auto; margin-bottom: 24px; }
  .totals-row { display: table; width: 100%; padding: 6px 0; border-bottom: 1px solid #f0f4f8; }
  .totals-row:last-child { border-bottom: none; }
  .totals-label { display: table-cell; font-size: 11px; color: #64748b; }
  .totals-value { display: table-cell; text-align: left; font-size: 11px; font-weight: 600; color: #1e293b; }
  .totals-total { background: #1a6fc4; border-radius: 6px; padding: 10px 12px; margin-top: 8px; }
  .totals-total .totals-label { color: #fff; font-weight: 700; font-size: 12px; }
  .totals-total .totals-value { color: #fff; font-size: 16px; font-weight: 800; }
  .totals-balance { background: #fee2e2; border-radius: 6px; padding: 8px 12px; margin-top: 4px; }
  .totals-balance .totals-label { color: #991b1b; font-weight: 600; }
  .totals-balance .totals-value { color: #dc2626; font-size: 13px; font-weight: 700; }
  .totals-paid { background: #dcfce7; border-radius: 6px; padding: 8px 12px; margin-top: 4px; }
  .totals-paid .totals-label { color: #166534; font-weight: 600; }
  .totals-paid .totals-value { color: #16a34a; font-size: 13px; font-weight: 700; }
  /* ── Payments ── */
  .payments-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #94a3b8; margin-bottom: 8px; }
  .payment-row { display: table; width: 100%; padding: 6px 0; border-bottom: 1px solid #f0f4f8; }
  .payment-cell { display: table-cell; font-size: 11px; color: #64748b; }
  .payment-cell.amount { font-weight: 700; color: #16a34a; text-align: left; }
  /* ── Footer ── */
  .footer { margin-top: 30px; padding-top: 12px; border-top: 1px solid #e2e8f0; text-align: center; }
  .footer p { font-size: 10px; color: #94a3b8; line-height: 1.6; }
</style>
</head>
<body>

  {{-- ── Header ── --}}
  <div class="header">
    <div class="header-left">
      <div class="clinic-name">{{ get_application_name() }}</div>
      <div class="clinic-sub">{{ setting('address', '') }}</div>
      <div class="clinic-sub">{{ setting('phone', '') }} · {{ setting('email', '') }}</div>
    </div>
    <div class="header-right">
      <div class="invoice-num">{{ $invoice->invoice_number }}</div>
      <div class="invoice-date">{{ $invoice->created_at->format('d F Y') }}</div>
      @if($invoice->due_date)
      <div class="invoice-date">{{ __('Due') }}: {{ $invoice->due_date->format('d F Y') }}</div>
      @endif
      <span class="status-badge {{ $invoice->status === 'paid' ? 'status-paid' : '' }}">
        {{ strtoupper(str_replace('_', ' ', $invoice->status)) }}
      </span>
    </div>
  </div>

  {{-- ── Parties ── --}}
  <div class="parties">
    <div class="party">
      <div class="party-label">{{ __('From') }} / من</div>
      <div class="party-name">{{ get_application_name() }}</div>
      <div class="party-info">
        {{ setting('address', '') }}<br>
        {{ setting('phone', '') }}<br>
        {{ setting('email', '') }}
      </div>
    </div>
    <div class="party-spacer"></div>
    <div class="party">
      <div class="party-label">{{ __('Billed to') }} / الفاتورة إلى</div>
      <div class="party-name">{{ $invoice->patient?->name }}</div>
      <div class="party-info">
        {{ $invoice->patient?->phone }}<br>
        {{ $invoice->patient?->email }}<br>
        {{ $invoice->patient?->address }}
      </div>
    </div>
  </div>

  {{-- ── Line items ── --}}
  <table class="items-table">
    <thead>
      <tr>
        <th>#</th>
        <th>{{ __('Description') }} / الوصف</th>
        <th class="num">{{ __('Qty') }}</th>
        <th class="num">{{ __('Unit Price') }}</th>
        <th class="num">{{ __('Discount') }}</th>
        <th class="num">{{ __('Total') }}</th>
      </tr>
    </thead>
    <tbody>
      @foreach($invoice->items as $i => $item)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->description }}</td>
        <td class="num">{{ $item->quantity }}</td>
        <td class="num">{{ number_format($item->unit_price, 2) }}</td>
        <td class="num">{{ $item->discount > 0 ? number_format($item->discount, 2) : '—' }}</td>
        <td class="num" style="font-weight:700;">{{ number_format($item->total, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{-- ── Totals ── --}}
  <div class="totals">
    <div class="totals-row">
      <span class="totals-label">{{ __('Subtotal') }}</span>
      <span class="totals-value">{{ number_format($invoice->subtotal, 2) }} {{ $invoice->currency }}</span>
    </div>
    @if($invoice->discount_amount > 0)
    <div class="totals-row">
      <span class="totals-label">{{ __('Discount') }}</span>
      <span class="totals-value">— {{ number_format($invoice->discount_amount, 2) }}</span>
    </div>
    @endif
    @if($invoice->tax_amount > 0)
    <div class="totals-row">
      <span class="totals-label">{{ __('Tax') }}</span>
      <span class="totals-value">{{ number_format($invoice->tax_amount, 2) }}</span>
    </div>
    @endif
    <div class="totals-total">
      <div class="totals-row" style="padding:0;border:none;">
        <span class="totals-label">{{ __('Total') }} / المجموع</span>
        <span class="totals-value">{{ number_format($invoice->total, 2) }} {{ $invoice->currency }}</span>
      </div>
    </div>
    @if($invoice->paid_amount > 0)
    <div class="totals-paid">
      <div class="totals-row" style="padding:0;border:none;">
        <span class="totals-label">{{ __('Paid') }} / المدفوع</span>
        <span class="totals-value">{{ number_format($invoice->paid_amount, 2) }}</span>
      </div>
    </div>
    @endif
    @if($invoice->remaining_balance > 0)
    <div class="totals-balance">
      <div class="totals-row" style="padding:0;border:none;">
        <span class="totals-label">{{ __('Balance Due') }} / الرصيد المتبقي</span>
        <span class="totals-value">{{ number_format($invoice->remaining_balance, 2) }}</span>
      </div>
    </div>
    @endif
  </div>

  {{-- ── Payment history ── --}}
  @if($invoice->payments->isNotEmpty())
  <div class="payments-title">{{ __('Payment History') }} / سجل المدفوعات</div>
  @foreach($invoice->payments as $payment)
  <div class="payment-row">
    <span class="payment-cell">{{ $payment->payment_date->format('d M Y') }}</span>
    <span class="payment-cell">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</span>
    @if($payment->reference)
    <span class="payment-cell">Ref: {{ $payment->reference }}</span>
    @endif
    <span class="payment-cell amount">{{ number_format($payment->amount, 2) }} {{ $invoice->currency }}</span>
  </div>
  @endforeach
  @endif

  {{-- ── Footer ── --}}
  <div class="footer">
    <p>
      {{ get_application_name() }} · {{ setting('address', '') }}<br>
      {{ setting('phone', '') }} · {{ setting('email', '') }}<br>
      {{ __('Thank you for choosing our clinic. We appreciate your trust.') }}
      · شكراً لاختياركم عيادتنا. نقدّر ثقتكم.
    </p>
  </div>

</body>
</html>
