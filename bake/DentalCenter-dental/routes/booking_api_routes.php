<?php
// ============================================================
// BOOKING ENGINE API ROUTES — append to routes/api.php
//
// Find the existing booking routes group in api.php and
// replace the submitBooking route with this full group.
// ============================================================

use App\Http\Controllers\API\FrontendBookingController;

Route::prefix('patient/booking')->group(function () {

    // Public routes — no auth required
    Route::get('config',       [FrontendBookingController::class, 'getConfig']);
    Route::get('services',     [FrontendBookingController::class, 'getServices']);
    Route::get('resources',    [FrontendBookingController::class, 'getResources']);
    Route::get('availability', [FrontendBookingController::class, 'getAvailability']);
    Route::post('check-slot',  [FrontendBookingController::class, 'checkSlot']);
    Route::post('submit',      [FrontendBookingController::class, 'submitBooking']);

    // Reschedule — optionally protected by patient auth
    Route::put('{id}/reschedule', [FrontendBookingController::class, 'reschedule']);
});
