<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date'       => 'date:Y-m-d',
        'start_time' => 'string',
        'end_time'   => 'string',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function scopeAvailable($q)
    {
        return $q->where('status', 'available');
    }

    public function scopeBooked($q)
    {
        return $q->where('status', 'booked');
    }

    public function scopeForDoctor($q, $doctorId)
    {
        return $q->where('doctor_id', $doctorId);
    }

    public function scopeForDate($q, $date)
    {
        return $q->where('date', $date);
    }

    public function markBooked(Appointment $appointment)
    {
        $this->update([
            'status'         => 'booked',
            'appointment_id' => $appointment->id,
        ]);
    }
}
