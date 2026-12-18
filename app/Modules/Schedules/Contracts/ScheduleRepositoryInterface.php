<?php

namespace App\Modules\Schedules\Contracts;

use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Schedules\Models\WorkingSchedule;
use Illuminate\Support\Collection;

interface ScheduleRepositoryInterface
{
    /**
     * @return Collection<int, WorkingSchedule>
     */
    public function forSpecialist(int $specialistId): Collection;

    public function forSpecialistAndDay(int $specialistId, DayOfWeek $day): ?WorkingSchedule;

    /**
     * @param  array<int, WorkingScheduleData>  $schedules
     */
    public function upsertWeeklySchedule(int $specialistId, array $schedules): void;
}
