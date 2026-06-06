<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static $rules = [
        'invoice_id' => 'required|exists:invoices,id',
        'provider' => 'required|string|max:255',
        'transaction_id' => 'nullable|string|max:255',
        'status' => 'required|in:pending,success,failed',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
