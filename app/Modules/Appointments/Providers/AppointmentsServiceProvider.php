<?php

namespace App\Modules\Appointments\Providers;

use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Contracts\AppointmentWriterInterface;
use App\Modules\Appointments\Contracts\AvailabilityCalculatorInterface;
use App\Modules\Appointments\Repositories\EloquentAppointmentRepository;
use App\Modules\Appointments\Services\SlotAvailabilityCalculator;
use Illuminate\Support\ServiceProvider;

class AppointmentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            AppointmentReaderInterface::class,
            EloquentAppointmentRepository::class,
        );

        $this->app->bind(
            AppointmentWriterInterface::class,
            EloquentAppointmentRepository::class,
        );

        $this->app->bind(
            AvailabilityCalculatorInterface::class,
            SlotAvailabilityCalculator::class,
        );
    }
}
