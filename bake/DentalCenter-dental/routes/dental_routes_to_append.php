<?php
// ============================================================
// DENTAL ROUTES — append these inside the auth:admin group
// in routes/admin.php
//
// Find this line in admin.php:
//   Route::resource('appointments', AppointmentController::class);
// Replace it with the block below.
// ============================================================

use App\Http\Controllers\Admin\Appointments\AppointmentController;
use App\Http\Controllers\Admin\Leads\LeadController;
use App\Http\Controllers\Admin\FollowUps\FollowUpController;
use App\Http\Controllers\Admin\DentalInvoices\DentalInvoiceController;
use App\Http\Controllers\Admin\DoctorVacations\DoctorVacationController;

// ── Appointments (replaces old resource) ──────────────────────────────
Route::resource('appointments', AppointmentController::class);
Route::prefix('appointments')->name('appointments.')->group(function () {
    Route::post('{id}/complete',      [AppointmentController::class, 'complete'])->name('complete');
    Route::post('{id}/no-show',       [AppointmentController::class, 'noShow'])->name('no-show');
    Route::post('{id}/confirm',       [AppointmentController::class, 'confirm'])->name('confirm');
    Route::post('{id}/cancel',        [AppointmentController::class, 'cancel'])->name('cancel');
    Route::put('{id}/status',         [AppointmentController::class, 'updateStatus'])->name('update-status');
    Route::get('view/calendar',       [AppointmentController::class, 'calendar'])->name('calendar');
});

// ── Leads CRM ─────────────────────────────────────────────────────────
Route::resource('leads', LeadController::class);
Route::prefix('leads')->name('leads.')->group(function () {
    Route::get('view/kanban',        [LeadController::class, 'kanban'])->name('kanban');
    Route::put('{id}/status',        [LeadController::class, 'updateStatus'])->name('update-status');
    Route::post('{id}/note',         [LeadController::class, 'addNote'])->name('add-note');
    Route::post('{id}/assign',       [LeadController::class, 'assign'])->name('assign');
    Route::post('{id}/convert',      [LeadController::class, 'convert'])->name('convert');
});

// ── Follow-Ups ────────────────────────────────────────────────────────
Route::resource('follow_ups', FollowUpController::class);
Route::prefix('follow-ups')->name('follow_ups.')->group(function () {
    Route::post('{id}/complete',     [FollowUpController::class, 'complete'])->name('complete');
    Route::post('{id}/assign',       [FollowUpController::class, 'assign'])->name('assign');
});

// ── Dental Invoices ───────────────────────────────────────────────────
Route::resource('dental_invoices', DentalInvoiceController::class);
Route::post('dental_invoices/{id}/redeem-points', [DentalInvoiceController::class, 'redeemPoints'])->name('dental_invoices.redeem_points');
Route::prefix('dental-invoices')->name('dental_invoices.')->group(function () {
    Route::post('{id}/payment',      [DentalInvoiceController::class, 'addPayment'])->name('add-payment');
    Route::post('{id}/issue',        [DentalInvoiceController::class, 'issue'])->name('issue');
    Route::post('{id}/cancel',       [DentalInvoiceController::class, 'cancel'])->name('cancel');
    Route::get('{id}/pdf',           [DentalInvoiceController::class, 'pdf'])->name('pdf');
});

// ── Doctor Vacations ──────────────────────────────────────────────────
Route::prefix('doctor-vacations')->name('doctor_vacations.')->group(function () {
    Route::get('/',                  [DoctorVacationController::class, 'index'])->name('index');
    Route::post('/',                 [DoctorVacationController::class, 'store'])->name('store');
    Route::delete('{id}',            [DoctorVacationController::class, 'destroy'])->name('destroy');
    Route::get('doctor/{doctorId}',  [DoctorVacationController::class, 'forDoctor'])->name('for-doctor');
});

// ── WhatsApp ───────────────────────────────────────────────────────────
Route::prefix('whatsapp')->name('whatsapp.')->group(function () {
    Route::get('/',                      [WhatsAppController::class, 'index'])->name('index');
    Route::post('/send',                 [WhatsAppController::class, 'send'])->name('send');
    Route::get('/logs',                  [WhatsAppController::class, 'logs'])->name('logs');
    Route::post('/logs/{id}/retry',      [WhatsAppController::class, 'retry'])->name('retry');
});

// ── Reports ────────────────────────────────────────────────────────────────
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/',              [ReportsController::class, 'index'])->name('index');
    Route::get('/revenue',       [ReportsController::class, 'revenue'])->name('revenue');
    Route::get('/appointments',  [ReportsController::class, 'appointments'])->name('appointments');
    Route::get('/doctors',       [ReportsController::class, 'doctors'])->name('doctors');
    Route::get('/leads',         [ReportsController::class, 'leads'])->name('leads');
    Route::get('/patients',      [ReportsController::class, 'patients'])->name('patients');
    Route::get('/export/{type}', [ReportsController::class, 'export'])->name('export');
});
