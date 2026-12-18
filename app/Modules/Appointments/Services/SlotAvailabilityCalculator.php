<?php

namespace App\Modules\Appointments\Services;

use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Contracts\AvailabilityCalculatorInterface;
use App\Modules\Appointments\DTOs\TimeSlot;
use App\Modules\Catalog\Models\Service;
use App\Modules\Schedules\Contracts\ScheduleRepositoryInterface;
use App\Modules\Schedules\Contracts\TimeOffRepositoryInterface;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Models\Specialist;
use Carbon\CarbonInterface;

class SlotAvailabilityCalculator implements AvailabilityCalculatorInterface
{
    private const int STEP_MINUTES = 15;

    public function __construct(
        private readonly ScheduleRepositoryInterface $schedules,
        private readonly TimeOffRepositoryInterface $timeOffs,
        private readonly AppointmentReaderInterface $appointments,
    ) {}

    public function availableSlots(Specialist $specialist, Service $service, CarbonInterface $date): array
    {
        if (! $specialist->is_active || ! $service->is_active) {
            return [];
        }

        $offersService = $specialist->services()->where('services.id', $service->id)->exists();

        if (! $offersService) {
            return [];
        }

        if ($date->copy()->endOfDay()->isPast()) {
            return [];
        }

        $day = DayOfWeek::from($date->dayOfWeekIso);
        $schedule = $this->schedules->forSpecialistAndDay($specialist->id, $day);

        if ($schedule === null) {
            return [];
        }

        $workStart = $date->copy()->setTimeFromTimeString($schedule->start_time);
        $workEnd = $date->copy()->setTimeFromTimeString($schedule->end_time);

        if ($workEnd->lessThanOrEqualTo($workStart)) {
            return [];
        }

        $breakStart = $schedule->break_start !== null ? $date->copy()->setTimeFromTimeString($schedule->break_start) : null;
        $breakEnd = $schedule->break_end !== null ? $date->copy()->setTimeFromTimeString($schedule->break_end) : null;

        $timeOffs = $this->timeOffs->forSpecialistBetween($specialist->id, $workStart, $workEnd);
        $existingAppointments = $this->appointments->findBlockingForSpecialistOnDate($specialist->id, $date);

        $slots = [];
        $now = now();
        $cursor = $workStart->copy();

        while (true) {
            $candidateEnd = $cursor->copy()->addMinutes($service->duration_minutes);

            if ($candidateEnd->greaterThan($workEnd)) {
                break;
            }

            if ($cursor->greaterThan($now) && ! $this->overlapsWindow($cursor, $candidateEnd, $breakStart, $breakEnd)) {
                $blockedByTimeOff = $timeOffs->contains(
                    fn ($timeOff): bool => $this->overlapsWindow($cursor, $candidateEnd, $timeOff->starts_at, $timeOff->ends_at)
                );

                $blockedByAppointment = $existingAppointments->contains(
                    fn ($appointment): bool => $this->overlapsWindow($cursor, $candidateEnd, $appointment->starts_at, $appointment->ends_at)
                );

                if (! $blockedByTimeOff && ! $blockedByAppointment) {
                    $slots[] = new TimeSlot(
                        startsAt: $cursor->copy(),
                        endsAt: $candidateEnd,
                        label: $cursor->format('H:i'),
                    );
                }
            }

            $cursor = $cursor->copy()->addMinutes(self::STEP_MINUTES);
        }

        return $slots;
    }

    private function overlapsWindow(
        CarbonInterface $start,
        CarbonInterface $end,
        ?CarbonInterface $windowStart,
        ?CarbonInterface $windowEnd,
    ): bool {
        if ($windowStart === null || $windowEnd === null) {
            return false;
        }

        return $start->lessThan($windowEnd) && $end->greaterThan($windowStart);
    }
}
