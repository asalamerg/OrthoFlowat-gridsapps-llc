<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadNote extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static $rules = [
        'lead_id'      => 'required|exists:leads,id',
        'note'         => 'required|string',
        'action_taken' => 'nullable|string|max:100',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Human-readable action icons for the timeline UI */
    public function getActionIconAttribute(): string
    {
        return match ($this->action_taken) {
            'called'         => 'fa-phone',
            'whatsapp_sent'  => 'fa-whatsapp fab',
            'emailed'        => 'fa-envelope',
            'visited'        => 'fa-user',
            'sms_sent'       => 'fa-sms',
            default          => 'fa-sticky-note',
        };
    }
}
