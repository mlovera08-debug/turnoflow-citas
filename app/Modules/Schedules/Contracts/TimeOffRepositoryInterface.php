<?php

namespace App\Modules\Schedules\Contracts;

use App\Modules\Schedules\DTOs\TimeOffData;
use App\Modules\Schedules\Models\TimeOff;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

interface TimeOffRepositoryInterface
{
    /**
     * @return Collection<int, TimeOff>
     */
    public function forSpecialistBetween(int $specialistId, CarbonInterface $from, CarbonInterface $to): Collection;

    /**
     * @return Collection<int, TimeOff>
     */
    public function allForSpecialist(int $specialistId): Collection;

    public function create(TimeOffData $data): TimeOff;

    public function delete(TimeOff $timeOff): void;
}
