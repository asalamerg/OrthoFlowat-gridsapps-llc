<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateBookingSlots extends Command
{
    protected $signature = 'booking:generate-slots
        {--days=14 : Number of future days to generate}
        {--branch= : Restrict to a single branch ID}
        {--force : Regenerate even if slots already exist}';

    protected $description = 'Pre-generate available time slots for all doctors';

    public function handle()
    {
        $daysAhead = (int) $this->option('days');
        $branchId = $this->option('branch') ? (int) $this->option('branch') : null;
        $force = $this->option('force');

        $doctors = Doctor::with('schedules')
            ->active()
            ->bookable()
            ->whereHas('schedules')
            ->get();

        if ($doctors->isEmpty()) {
            $this->warn('No bookable doctors with schedules found.');
            return 0;
        }

        $this->info("Generating slots for {$doctors->count()} doctors over {$daysAhead} days...");

        $startDate = Carbon::today()->addDay();
        $endDate = Carbon::today()->addDays($daysAhead);

        $created = 0;
        $skipped = 0;

        foreach ($doctors as $doctor) {
            $this->line("  Processing {$doctor->name}...");

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $dayOfWeek = $date->dayOfWeek;

                $schedule = $doctor->schedules->firstWhere('day_of_week', $dayOfWeek);
                if (!$schedule) {
                    continue;
                }

                $duration = (int) $schedule->duration;
                $buffer = (int) ($schedule->buffer_time ?? 0);
                $dateStr = $date->format('Y-m-d');

                if ($duration <= 0) {
                    continue;
                }

                if (!$force) {
                    $existing = TimeSlot::where('doctor_id', $doctor->id)
                        ->where('date', $dateStr)
                        ->exists();

                    if ($existing) {
                        $this->line("    {$dateStr}: slots already exist, skipping");
                        continue;
                    }
                } else {
                    TimeSlot::where('doctor_id', $doctor->id)
                        ->where('date', $dateStr)
                        ->delete();
                }

                $startTime = Carbon::parse($dateStr . ' ' . $schedule->start_time->format('H:i'));
                $endTime = Carbon::parse($dateStr . ' ' . $schedule->end_time->format('H:i'));

                $current = $startTime->copy();
                $dayCreated = 0;

                while ($current->copy()->addMinutes($duration)->lte($endTime)) {
                    $slotEnd = $current->copy()->addMinutes($duration);

                    TimeSlot::create([
                        'doctor_id'  => $doctor->id,
                        'branch_id'  => $branchId,
                        'date'       => $dateStr,
                        'start_time' => $current->format('H:i'),
                        'end_time'   => $slotEnd->format('H:i'),
                        'status'     => 'available',
                    ]);

                    $dayCreated++;
                    $current->addMinutes($duration + $buffer);
                }

                if ($dayCreated > 0) {
                    $created += $dayCreated;
                    $this->line("    {$dateStr}: {$dayCreated} slots created");
                }
            }
        }

        $this->info("Done. Created {$created} slots.");

        return 0;
    }
}
