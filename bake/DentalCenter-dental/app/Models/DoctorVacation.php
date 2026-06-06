<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// ════════════════════════════════════════════════════════════════════════
// DoctorVacation — blocked dates for booking availability
// ════════════════════════════════════════════════════════════════════════
class DoctorVacation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'vacation_date' => 'date',
    ];

    public static $rules = [
        'doctor_id'     => 'required|exists:doctors,id',
        'vacation_date' => 'required|date|after_or_equal:today',
        'start_time'    => 'nullable|date_format:H:i',
        'end_time'      => 'nullable|date_format:H:i|after:start_time',
        'reason'        => 'nullable|string|max:255',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Is this a full-day block? */
    public function isFullDay(): bool
    {
        return is_null($this->start_time) && is_null($this->end_time);
    }

    /**
     * Does this vacation block overlap a specific time slot?
     * Used by the booking availability engine.
     */
    public function blocksSlot(string $slotStart, string $slotEnd): bool
    {
        if ($this->isFullDay()) return true;

        // Partial day — check time overlap
        $vacStart = strtotime($this->start_time);
        $vacEnd   = strtotime($this->end_time);
        $sStart   = strtotime($slotStart);
        $sEnd     = strtotime($slotEnd);

        return $sStart < $vacEnd && $sEnd > $vacStart;
    }
}
