<?php
// ================================================================
// WHATSAPP SETUP INSTRUCTIONS
// Run these steps on your server after deploying the files
// ================================================================

/*
 * STEP 1 — Install Twilio SDK
 * Run on your server:
 *
 *   composer require twilio/sdk
 *
 * ----------------------------------------------------------------
 *
 * STEP 2 — Add to your .env file:
 *
 *   TWILIO_SID=ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
 *   TWILIO_TOKEN=your_auth_token_here
 *   TWILIO_WHATSAPP_FROM=+14155238886
 *
 *   # Switch queue to database for proper async processing
 *   QUEUE_CONNECTION=database
 *
 * ----------------------------------------------------------------
 *
 * STEP 3 — Add to config/services.php (inside the return array):
 *
 *   'twilio' => [
 *       'sid'            => env('TWILIO_SID'),
 *       'token'          => env('TWILIO_AUTH_TOKEN'),
 *       'whatsapp_from'  => env('TWILIO_WHATSAPP_FROM'),
 *   ],
 *
 * ----------------------------------------------------------------
 *
 * STEP 4 — Register the whatsapp_templates config:
 * Copy whatsapp_templates.php into your config/ directory.
 * Laravel auto-loads all files in config/
 *
 * ----------------------------------------------------------------
 *
 * STEP 5 — Create the jobs table (for queue):
 *
 *   php artisan queue:table
 *   php artisan migrate
 *
 * ----------------------------------------------------------------
 *
 * STEP 6 — Split WhatsAppJobs.php into 4 separate files:
 *
 *   app/Jobs/SendAppointmentConfirmationJob.php
 *   app/Jobs/SendAppointmentReminderJob.php
 *   app/Jobs/SendRescheduleNotificationJob.php
 *   app/Jobs/SendFollowUpNotificationJob.php
 *
 *   Each file should contain only its own class.
 *   Remove the other 3 classes from each file.
 *   Keep the namespace and all use statements.
 *
 * ----------------------------------------------------------------
 *
 * STEP 7 — Set up the cron on your server (via Forge):
 * In Forge → your server → Scheduler, add:
 *
 *   Command:   php /path/to/artisan schedule:run
 *   Frequency: Every minute
 *
 * ----------------------------------------------------------------
 *
 * STEP 8 — Start the queue worker (via Forge):
 * In Forge → your site → Queue Workers, add:
 *
 *   Connection: database
 *   Queue:      notifications
 *   Timeout:    60
 *   Memory:     128
 *   Tries:      3
 *
 * ----------------------------------------------------------------
 *
 * STEP 9 — Add WhatsApp routes to routes/admin.php:
 *
 *   use App\Http\Controllers\Admin\WhatsApp\WhatsAppController;
 *
 *   Route::prefix('whatsapp')->name('whatsapp.')->group(function () {
 *       Route::get('/',                [WhatsAppController::class, 'index'])->name('index');
 *       Route::get('compose',          [WhatsAppController::class, 'compose'])->name('compose');
 *       Route::post('send',            [WhatsAppController::class, 'send'])->name('send');
 *       Route::post('send-template',   [WhatsAppController::class, 'sendTemplate'])->name('send-template');
 *       Route::post('resend/{logId}',  [WhatsAppController::class, 'resend'])->name('resend');
 *   });
 *
 * ----------------------------------------------------------------
 *
 * STEP 10 — Test end-to-end:
 *
 *   php artisan tinker
 *   >>> $appt = App\Models\Appointment::with(['patient','doctor','relatedService'])->first();
 *   >>> app(App\Services\WhatsAppService::class)->sendConfirmation($appt);
 *   # Should return true and you should receive a WhatsApp message
 *
 * ================================================================
 * TESTING WITHOUT TWILIO (development mode)
 * ================================================================
 * If TWILIO_SID is empty in .env, WhatsAppService automatically
 * falls back to logging mode — messages are written to laravel.log
 * instead of being sent via Twilio. Safe for local development.
 *
 */

// ================================================================
// services.php snippet — add inside the return [] array
// ================================================================
return [
    'twilio' => [
        'sid'           => env('TWILIO_SID'),
        'token'         => env('TWILIO_AUTH_TOKEN'),
        'whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
    ],
];
