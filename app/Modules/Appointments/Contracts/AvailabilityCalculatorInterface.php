<?php

namespace App\Modules\Appointments\Contracts;

use App\Modules\Appointments\DTOs\TimeSlot;
use App\Modules\Catalog\Models\Service;
use App\Modules\Specialists\Models\Specialist;
use Carbon\CarbonInterface;

interface AvailabilityCalculatorInterface
{
    /**
     * @return array<int, TimeSlot>
     */
    public function availableSlots(Specialist $specialist, Service $service, CarbonInterface $date): array;
}
