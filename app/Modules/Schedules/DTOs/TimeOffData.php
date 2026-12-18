<?php

namespace App\Modules\Schedules\DTOs;

use Carbon\CarbonInterface;

final readonly class TimeOffData
{
    public function __construct(
        public int $specialistId,
        public CarbonInterface $startsAt,
        public CarbonInterface $endsAt,
        public ?string $reason = null,
    ) {}
}
