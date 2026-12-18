<?php

namespace App\Modules\Schedules\DTOs;

use App\Modules\Schedules\Enums\DayOfWeek;

final readonly class WorkingScheduleData
{
    public function __construct(
        public DayOfWeek $dayOfWeek,
        public string $startTime,
        public string $endTime,
        public ?string $breakStart = null,
        public ?string $breakEnd = null,
        public bool $isActive = true,
    ) {}
}
