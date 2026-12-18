<?php

namespace App\Modules\Schedules\Providers;

use App\Modules\Schedules\Contracts\ScheduleRepositoryInterface;
use App\Modules\Schedules\Contracts\TimeOffRepositoryInterface;
use App\Modules\Schedules\Repositories\EloquentScheduleRepository;
use App\Modules\Schedules\Repositories\EloquentTimeOffRepository;
use Illuminate\Support\ServiceProvider;

class SchedulesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ScheduleRepositoryInterface::class,
            EloquentScheduleRepository::class,
        );

        $this->app->bind(
            TimeOffRepositoryInterface::class,
            EloquentTimeOffRepository::class,
        );
    }
}
