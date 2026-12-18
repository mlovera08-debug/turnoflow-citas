<?php

namespace App\Modules\Schedules\Repositories;

use App\Modules\Schedules\Contracts\ScheduleRepositoryInterface;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Schedules\Models\WorkingSchedule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentScheduleRepository implements ScheduleRepositoryInterface
{
    public function forSpecialist(int $specialistId): Collection
    {
        return WorkingSchedule::query()
            ->where('specialist_id', $specialistId)
            ->orderBy('day_of_week')
            ->get();
    }

    public function forSpecialistAndDay(int $specialistId, DayOfWeek $day): ?WorkingSchedule
    {
        return WorkingSchedule::query()
            ->where('specialist_id', $specialistId)
            ->where('day_of_week', $day->value)
            ->where('is_active', true)
            ->first();
    }

    public function upsertWeeklySchedule(int $specialistId, array $schedules): void
    {
        DB::transaction(function () use ($specialistId, $schedules): void {
            foreach ($schedules as $schedule) {
                WorkingSchedule::query()->updateOrCreate(
                    [
                        'specialist_id' => $specialistId,
                        'day_of_week' => $schedule->dayOfWeek->value,
                    ],
                    [
                        'start_time' => $schedule->startTime,
                        'end_time' => $schedule->endTime,
                        'break_start' => $schedule->breakStart,
                        'break_end' => $schedule->breakEnd,
                        'is_active' => $schedule->isActive,
                    ]
                );
            }
        });
    }
}
