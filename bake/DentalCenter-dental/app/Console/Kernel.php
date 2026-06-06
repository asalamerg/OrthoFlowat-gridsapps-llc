<?php

namespace App\Console;

use App\Jobs\SendAppointmentReminderJob;
use App\Models\Appointment;
use App\Models\FollowUp;
use Illuminate\Console\Scheduling\Schedule;
use App\Services\RewardsService;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // ── Send appointment reminders ─────────────────────────────────────
        // Every day at 9:00 AM: find all appointments tomorrow and send reminders
        $schedule->call(function () {
            $tomorrow = now()->addDay()->toDateString();

            $appointments = Appointment::with(['patient', 'doctor', 'relatedService'])
                ->whereDate('date', $tomorrow)
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereNull('deleted_at')
                ->get();

            $count = 0;
            foreach ($appointments as $appointment) {
                // Skip if no phone number available
                $phone = $appointment->patient?->phone ?? $appointment->client_phone;
                if (!$phone) continue;

                SendAppointmentReminderJob::dispatch($appointment)
                    ->onQueue('notifications');
                $count++;
            }

            Log::info("[Scheduler] Reminder jobs dispatched: {$count} for {$tomorrow}");
        })->dailyAt('09:00')->name('send-appointment-reminders')->withoutOverlapping();

        // ── Auto-create follow-up tasks ────────────────────────────────────
        // Every day at 8:00 AM: find completed appointments that need follow-ups
        $schedule->call(function () {
            $threeDaysAgo = now()->subDays(3)->toDateString();

            $appointments = Appointment::with(['patient'])
                ->whereDate('date', $threeDaysAgo)
                ->where('status', 'completed')
                ->where('follow_up_due', true)
                ->whereDoesntHave(
                    'followUps',
                    fn($q) =>
                    $q->where('type', 'post_visit')
                )
                ->get();

            $count = 0;
            foreach ($appointments as $appointment) {
                FollowUp::createForCompletedAppointment($appointment, 0);
                $count++;
            }

            Log::info("[Scheduler] Follow-up tasks created: {$count}");
        })->dailyAt('08:00')->name('create-follow-up-tasks')->withoutOverlapping();

        // ── Mark old confirmed appointments as no-show ─────────────────────
        // Every day at 11:00 PM: appointments from today that are still "confirmed"
        // and their end_time has passed are likely no-shows
        $schedule->call(function () {
            $today = now()->toDateString();
            $now   = now()->format('H:i');

            $noShows = Appointment::whereDate('date', $today)
                ->where('status', 'confirmed')
                ->where('end_time', '<', $now)
                ->get();

            $count = 0;
            foreach ($noShows as $appointment) {
                $appointment->markNoShow();
                \App\Jobs\SendFollowUpNotificationJob::dispatch($appointment)
                    ->delay(now()->addHours(2))
                    ->onQueue('notifications');
                $count++;
            }

            if ($count > 0) {
                Log::info("[Scheduler] Auto-marked {$count} appointments as no-show");
            }
        })->dailyAt('23:00')->name('mark-no-shows')->withoutOverlapping();

        // Expire reward points older than 365 days — runs on 1st of each month
        $schedule->call(function () {
            $expired = app(RewardsService::class)->expireOldPoints();
            \Illuminate\Support\Facades\Log::info("RewardsService: expired points for {$expired} patients.");
        })->monthly()->description('Expire old reward points');
    }

    /**
     * Register the commands for the application.
     */

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
