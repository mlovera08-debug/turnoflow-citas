<?php

namespace App\Modules\Schedules\Actions;

use App\Modules\Schedules\Contracts\TimeOffRepositoryInterface;
use App\Modules\Schedules\DTOs\TimeOffData;
use App\Modules\Schedules\Models\TimeOff;
use InvalidArgumentException;

class CreateTimeOffAction
{
    public function __construct(
        private readonly TimeOffRepositoryInterface $timeOffs,
    ) {}

    public function execute(TimeOffData $data): TimeOff
    {
        if ($data->endsAt->lessThanOrEqualTo($data->startsAt)) {
            throw new InvalidArgumentException('La fecha de fin del bloqueo debe ser posterior al inicio.');
        }

        return $this->timeOffs->create($data);
    }
}
