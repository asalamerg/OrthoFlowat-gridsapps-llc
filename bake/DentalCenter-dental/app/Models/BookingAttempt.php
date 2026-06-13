<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingAttempt extends Model
{
    protected $table = 'booking_attempts';

    protected $guarded = [];

    protected $casts = [
        'requested_date' => 'date',
    ];
}
