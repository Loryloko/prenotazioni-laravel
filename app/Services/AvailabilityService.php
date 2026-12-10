<?php

namespace App\Services;

use App\Models\Operator;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class AvailabilityService
{
    private const SLOT_STEP_MINUTES = 30;

    /**
     * Orari di inizio liberi per un operatore, un servizio e un giorno.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function slotsFor(Operator $operator, Service $service, CarbonImmutable $date): Collection
    {
        $day = $date->startOfDay();

        $isOnTimeOff = $operator->timeOffs()
            ->whereDate('start_date', '<=', $day->toDateString())
            ->whereDate('end_date', '>=', $day->toDateString())
            ->exists();

        if ($isOnTimeOff) {
            return collect();
        }

        $bookings = $operator->bookings()
            ->where('status', 'confirmed')
            ->where('starts_at', '<', $day->endOfDay())
            ->where('ends_at', '>', $day)
            ->get();

        $slots = collect();

        $workingHours = $operator->workingHours()
            ->where('weekday', $day->dayOfWeekIso)
            ->get();

        foreach ($workingHours as $hour) {
            $start = $day->setTimeFromTimeString($hour->start_time);
            $end = $day->setTimeFromTimeString($hour->end_time);

            for ($slot = $start; $slot->addMinutes($service->duration)->lte($end); $slot = $slot->addMinutes(self::SLOT_STEP_MINUTES)) {
                $slotEnd = $slot->addMinutes($service->duration);

                if ($slot->isPast()) {
                    continue;
                }

                $overlaps = $bookings->contains(
                    fn($booking) => $booking->starts_at->lt($slotEnd) && $booking->ends_at->gt($slot)
                );

                if (! $overlaps) {
                    $slots->push($slot);
                }
            }
        }

        return $slots
            ->unique(fn($slot) => $slot->timestamp)
            ->sortBy(fn($slot) => $slot->timestamp)
            ->values();
    }
}
