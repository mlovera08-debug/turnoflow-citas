<?php

namespace App\Modules\Schedules\Actions;

use App\Modules\Schedules\Contracts\ScheduleRepositoryInterface;
use App\Modules\Schedules\DTOs\WorkingScheduleData;

class SaveWeeklyScheduleAction
{
    public function __construct(
        private readonly ScheduleRepositoryInterface $schedules,
    ) {}

    /**
     * @param  array<int, WorkingScheduleData>  $schedules
     */
    public function execute(int $specialistId, array $schedules): void
    {
        $this->schedules->upsertWeeklySchedule($specialistId, $schedules);
    }
}
