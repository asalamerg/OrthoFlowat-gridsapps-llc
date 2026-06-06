<?php
// ================================================================
// PATIENT PORTAL API ROUTES
// Add these inside the existing patient protected group in api.php
//
// Find this in routes/api.php:
//   Route::group(['middleware' => 'auth:sanctum'], function () {
//       Route::post('auth/logout', ...);
//       Route::get('profile', ...);
//       Route::post('booking/submit', ...);
//   });
//
// ADD the following routes inside that same group:
// ================================================================

use App\Http\Controllers\API\Patients\PatientPortalController;
use App\Http\Controllers\API\FrontendBookingController;

// ── Patient Portal (all require Sanctum patient auth) ─────────────────────
Route::group(['middleware' => 'auth:sanctum'], function () {

    // Existing routes (keep these)
    Route::post('auth/logout', [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'logout']);
    Route::get('profile',     [\App\Http\Controllers\API\Patients\PatientAuthController::class, 'profile']);
    Route::put('profile',     [PatientPortalController::class, 'updateProfile']);

    // Dashboard
    Route::get('dashboard',   [PatientPortalController::class, 'dashboard']);

    // Appointments
    Route::get('appointments',           [PatientPortalController::class, 'appointments']);
    Route::get('appointments/{id}',      [PatientPortalController::class, 'appointmentDetail']);
    Route::put('booking/{id}/reschedule',[FrontendBookingController::class, 'reschedule']);

    // Invoices
    Route::get('invoices',               [PatientPortalController::class, 'invoices']);
    Route::get('invoices/{id}',          [PatientPortalController::class, 'invoiceDetail']);
    Route::get('invoices/{id}/pdf',      [PatientPortalController::class, 'invoicePdf']);

    // Rewards
    Route::get('rewards',                [PatientPortalController::class, 'rewards']);

    // Booking (existing + new)
    Route::post('booking/submit',        [FrontendBookingController::class, 'submitBooking']);
    Route::post('booking/check-slot',    [FrontendBookingController::class, 'checkSlot']);
});
