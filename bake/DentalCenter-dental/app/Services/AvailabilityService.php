<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorVacation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    /**
     * Get available time slots for a resource on a specific date.
     * Now excludes: doctor vacation days, partial vacation windows,
     * and only blocks pending/confirmed appointments (not cancelled/rescheduled).
     *
     * @param  mixed  $resource  Doctor or Consultant model instance
     * @param  string $date      Y-m-d format
     * @return array             Array of slot objects with start_time, end_time, available
     */
    public function getAvailableSlots($resource, string $date): array
    {
        $carbonDate = Carbon::parse($date);
        $dayOfWeek  = $carbonDate->dayOfWeek; // 0=Sunday … 6=Saturday

        // ── 1. Check if doctor is on vacation (full day) ──────────────────
        if ($this->isDoctorOnFullDayVacation($resource, $date)) {
            return [];
        }

        // ── 2. Get schedule for this day of week ──────────────────────────
        $schedule = $resource->schedules()
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$schedule) {
            return []; // Doctor doesn't work this day
        }

        $startTime = Carbon::parse($date . ' ' . Carbon::parse($schedule->start_time)->format('H:i'));
        $endTime   = Carbon::parse($date . ' ' . Carbon::parse($schedule->end_time)->format('H:i'));
        $duration  = (int) $schedule->duration;
        $buffer    = (int) ($schedule->buffer_time ?? 0);

        if ($duration <= 0) {
            return [];
        }

        // ── 3. Load existing booked appointments ──────────────────────────
        $foreignKey = $this->getForeignKey($resource);

        $booked = Appointment::where($foreignKey, $resource->id)
            ->where('date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        // ── 4. Load partial vacation windows for this date ────────────────
        $partialVacations = $this->getPartialVacations($resource, $date);

        // ── 5. Generate slots ─────────────────────────────────────────────
        $slots   = [];
        $current = $startTime->copy();

        while ($current->copy()->addMinutes($duration)->lte($endTime)) {
            $slotEnd = $current->copy()->addMinutes($duration);

            $startStr = $current->format('H:i');
            $endStr   = $slotEnd->format('H:i');

            $blockedBy = null;

            if ($this->isSlotBooked($current, $slotEnd, $booked)) {
                $blockedBy = 'booked';
            } elseif ($this->isSlotBlockedByVacation($startStr, $endStr, $partialVacations)) {
                $blockedBy = 'vacation';
            }

            $slots[] = [
                'start_time' => $startStr,
                'end_time'   => $endStr,
                'available'  => $blockedBy === null,
                'blocked_by' => $blockedBy, // null | 'booked' | 'vacation'
            ];

            $current->addMinutes($duration + $buffer);
        }

        return $slots;
    }

    // ── Vacation helpers ──────────────────────────────────────────────────

    private function isDoctorOnFullDayVacation($resource, string $date): bool
    {
        // Only doctors have vacations; consultants don't
        if (!method_exists($resource, 'vacations')) {
            return false;
        }

        return DoctorVacation::where('doctor_id', $resource->id)
            ->where('vacation_date', $date)
            ->whereNull('start_time') // full-day block has no time range
            ->exists();
    }

    private function getPartialVacations($resource, string $date): Collection
    {
        if (!method_exists($resource, 'vacations')) {
            return collect();
        }

        return DoctorVacation::where('doctor_id', $resource->id)
            ->where('vacation_date', $date)
            ->whereNotNull('start_time')
            ->get();
    }

    private function isSlotBlockedByVacation(
        string     $slotStart,
        string     $slotEnd,
        Collection $partialVacations
    ): bool {
        foreach ($partialVacations as $vacation) {
            if ($vacation->blocksSlot($slotStart, $slotEnd)) {
                return true;
            }
        }

        return false;
    }

    // ── Appointment overlap helpers ────────────────────────────────────────

    private function isSlotBooked(Carbon $slotStart, Carbon $slotEnd, Collection $appointments): bool
    {
        foreach ($appointments as $appt) {
            if (!$appt->start_time || !$appt->end_time) {
                continue;
            }

            $apptStart = Carbon::parse(
                $appt->date->format('Y-m-d') . ' ' . Carbon::parse($appt->start_time)->format('H:i')
            );
            $apptEnd = Carbon::parse(
                $appt->date->format('Y-m-d') . ' ' . Carbon::parse($appt->end_time)->format('H:i')
            );

            // Overlap: start A < end B && end A > start B
            if ($slotStart->lt($apptEnd) && $slotEnd->gt($apptStart)) {
                return true;
            }
        }

        return false;
    }

    // ── Utility ───────────────────────────────────────────────────────────

    private function getForeignKey($resource): string
    {
        return strtolower(class_basename($resource)) . '_id';
    }

    /**
     * Validate that a specific slot is still available.
     * Used by BookingService before creating an appointment.
     */
    public function isSlotAvailable($resource, string $date, string $startTime, string $endTime): bool
    {
        $slots = $this->getAvailableSlots($resource, $date);

        $reqStart = date('H:i', strtotime($startTime));
        $reqEnd   = date('H:i', strtotime($endTime));

        foreach ($slots as $slot) {
            if ($slot['start_time'] === $reqStart
                && $slot['end_time']   === $reqEnd
                && $slot['available']  === true
            ) {
                return true;
            }
        }

        return false;
    }
}
