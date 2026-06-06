<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// ════════════════════════════════════════════════════════════════════════
// DentalInvoice
// ════════════════════════════════════════════════════════════════════════
class DentalInvoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'total'           => 'decimal:2',
        'paid_amount'     => 'decimal:2',
        'due_date'        => 'date',
    ];

    // Status pipeline
    const STATUS_DRAFT          = 'draft';
    const STATUS_ISSUED         = 'issued';
    const STATUS_PARTIALLY_PAID = 'partially_paid';
    const STATUS_PAID           = 'paid';
    const STATUS_CANCELLED      = 'cancelled';

    public static $rules = [
        'patient_id' => 'required|exists:patients,id',
        'status'     => 'required|in:draft,issued,partially_paid,paid,cancelled',
        'total'      => 'required|numeric|min:0',
        'currency'   => 'required|string|max:10',
    ];

    // ── Auto-generate invoice number on create ────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (DentalInvoice $invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = static::generateInvoiceNumber();
            }
        });

        // Recalculate paid_amount and sync status after each payment
        static::saved(function (DentalInvoice $invoice) {
            // Only sync if we're not already inside a sync call
            if (!$invoice->isDirty('status')) {
                $invoice->syncStatus();
            }
        });
    }

    protected static function generateInvoiceNumber(): string
    {
        $year    = now()->year;
        $last    = static::whereYear('created_at', $year)
                         ->orderByDesc('id')
                         ->value('invoice_number');
        $lastNum = $last ? (int) substr($last, -4) : 0;

        return sprintf('INV-%d-%04d', $year, $lastNum + 1);
    }

    // ── Relations ─────────────────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function items()
    {
        return $this->hasMany(DentalInvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(DentalPayment::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeUnpaid($q)
    {
        return $q->whereIn('status', [self::STATUS_ISSUED, self::STATUS_PARTIALLY_PAID]);
    }

    public function scopeByStatus($q, string $status)
    {
        return $q->where('status', $status);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    public function getRemainingBalanceAttribute(): float
    {
        return round((float)$this->total - (float)$this->paid_amount, 2);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return (float)$this->paid_amount >= (float)$this->total;
    }

    /** Recalculate paid_amount from payments and update status */
    public function syncStatus(): void
    {
        $paid = (float) $this->payments()->sum('amount');

        $status = match (true) {
            $paid <= 0            => self::STATUS_ISSUED,
            $paid >= (float)$this->total => self::STATUS_PAID,
            default               => self::STATUS_PARTIALLY_PAID,
        };

        // Use query builder to avoid infinite loop
        static::where('id', $this->id)->update([
            'paid_amount' => $paid,
            'status'      => $status,
        ]);
    }

    /** Recalculate total from items */
    public function recalculate(): void
    {
        $subtotal = (float) $this->items()->sum(\Illuminate\Support\Facades\DB::raw('unit_price * quantity - discount'));
        $discount = (float) $this->discount_amount;
        $tax      = (float) $this->tax_amount;
        $total    = max(0, $subtotal - $discount + $tax);

        static::where('id', $this->id)->update([
            'subtotal' => $subtotal,
            'total'    => $total,
        ]);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'          => 'secondary',
            'issued'         => 'info',
            'partially_paid' => 'warning',
            'paid'           => 'success',
            'cancelled'      => 'danger',
            default          => 'secondary',
        };
    }
}

// ════════════════════════════════════════════════════════════════════════
// DentalInvoiceItem
// ════════════════════════════════════════════════════════════════════════
class DentalInvoiceItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'discount'   => 'decimal:2',
        'total'      => 'decimal:2',
        'quantity'   => 'integer',
    ];

    public static $rules = [
        'dental_invoice_id' => 'required|exists:dental_invoices,id',
        'description'       => 'required|string|max:500',
        'quantity'          => 'required|integer|min:1',
        'unit_price'        => 'required|numeric|min:0',
        'discount'          => 'nullable|numeric|min:0',
    ];

    protected static function booted(): void
    {
        // Auto-calculate item total
        static::saving(function (DentalInvoiceItem $item) {
            $item->total = round(
                ($item->unit_price * $item->quantity) - (float)($item->discount ?? 0),
                2
            );
        });

        // Recalculate invoice after item change
        static::saved(function (DentalInvoiceItem $item) {
            $item->dentalInvoice->recalculate();
        });

        static::deleted(function (DentalInvoiceItem $item) {
            $item->dentalInvoice->recalculate();
        });
    }

    public function dentalInvoice()
    {
        return $this->belongsTo(DentalInvoice::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }
}

// ════════════════════════════════════════════════════════════════════════
// DentalPayment
// ════════════════════════════════════════════════════════════════════════
class DentalPayment extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amount'       => 'decimal:2',
        'payment_date' => 'date',
    ];

    const METHODS = ['cash', 'card', 'bank_transfer', 'insurance', 'online'];

    public static $rules = [
        'dental_invoice_id' => 'required|exists:dental_invoices,id',
        'amount'            => 'required|numeric|min:0.01',
        'payment_date'      => 'required|date',
        'method'            => 'required|in:cash,card,bank_transfer,insurance,online',
        'reference'         => 'nullable|string|max:255',
    ];

    protected static function booted(): void
    {
        // After recording a payment, sync the invoice status
        static::saved(function (DentalPayment $payment) {
            $payment->dentalInvoice->syncStatus();
        });

        static::deleted(function (DentalPayment $payment) {
            $payment->dentalInvoice->syncStatus();
        });
    }

    public function dentalInvoice()
    {
        return $this->belongsTo(DentalInvoice::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(Admin::class, 'received_by');
    }

    public function getMethodIconAttribute(): string
    {
        return match ($this->method) {
            'cash'          => 'fa-money-bill',
            'card'          => 'fa-credit-card',
            'bank_transfer' => 'fa-university',
            'insurance'     => 'fa-shield-alt',
            'online'        => 'fa-globe',
            default         => 'fa-money-check',
        };
    }
}
