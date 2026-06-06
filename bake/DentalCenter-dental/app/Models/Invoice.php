<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $guarded = [];
    public static $rules = [
        'application_id' => 'required|exists:applications,id',
        'amount' => 'required|numeric|min:0',
        'currency' => 'required|string|max:10',
        'status' => 'required|in:pending,paid,failed',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
