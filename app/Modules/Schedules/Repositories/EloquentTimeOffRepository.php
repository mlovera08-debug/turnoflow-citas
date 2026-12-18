<?php

namespace App\Modules\Schedules\Repositories;

use App\Modules\Schedules\Contracts\TimeOffRepositoryInterface;
use App\Modules\Schedules\DTOs\TimeOffData;
use App\Modules\Schedules\Models\TimeOff;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class EloquentTimeOffRepository implements TimeOffRepositoryInterface
{
    public function forSpecialistBetween(int $specialistId, CarbonInterface $from, CarbonInterface $to): Collection
    {
        return TimeOff::query()
            ->where('specialist_id', $specialistId)
            ->where('starts_at', '<', $to)
            ->where('ends_at', '>', $from)
            ->orderBy('starts_at')
            ->get();
    }

    public function allForSpecialist(int $specialistId): Collection
    {
        return TimeOff::query()
            ->where('specialist_id', $specialistId)
            ->orderByDesc('starts_at')
            ->get();
    }

    public function create(TimeOffData $data): TimeOff
    {
        return TimeOff::query()->create([
            'specialist_id' => $data->specialistId,
            'starts_at' => $data->startsAt,
            'ends_at' => $data->endsAt,
            'reason' => $data->reason,
        ]);
    }

    public function delete(TimeOff $timeOff): void
    {
        $timeOff->delete();
    }
}
