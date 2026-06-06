<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;

    protected $guarded = [];
    public static $rules = [
        'application_id' => 'required|exists:applications,id',
        'license_no' => 'required|string|max:255|unique:licenses,license_no',
        'issued_at' => 'required|date',
        'expires_at' => 'required|date|after:issued_at',
        'pdf_path' => 'required|string|max:500',
        'qr_code' => 'nullable|string|max:255',
        'status' => 'required|in:active,expired,revoked',
    ];


    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function renewals()
    {
        return $this->hasMany(Renewal::class);
    }
}
