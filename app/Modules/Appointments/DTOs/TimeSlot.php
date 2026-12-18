<?php

namespace App\Modules\Appointments\DTOs;

use Carbon\CarbonInterface;

final readonly class TimeSlot
{
    public function __construct(
        public CarbonInterface $startsAt,
        public CarbonInterface $endsAt,
        public string $label,
    ) {}
}
