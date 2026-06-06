<?php

namespace Database\Seeders;

use App\Models\CourseBooking;
use App\Models\EventBooking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $eventBook =  EventBooking::create([
            'user_id' => 1,
            'event_id' => 1,
            'ticket_id' => uniqid(''),
            'payment_method' => 'any payment',
            'payment_status' => 'success'
        ]);

        $courseBook = CourseBooking::create([
            'user_id' => 1,
            'course_id' => 1,
            'order_number' => rand(),
            'payment_method' => 'any payment',
            'payment_status' => 'success'
        ]);
    }
}
