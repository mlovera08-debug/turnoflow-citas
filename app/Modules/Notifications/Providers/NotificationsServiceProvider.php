<?php

namespace App\Modules\Notifications\Providers;

use App\Modules\Appointments\Events\AppointmentBooked;
use App\Modules\Appointments\Events\AppointmentStatusChanged;
use App\Modules\Notifications\Contracts\AppointmentNotifierInterface;
use App\Modules\Notifications\Listeners\SendAppointmentBookedNotification;
use App\Modules\Notifications\Listeners\SendAppointmentStatusChangedNotification;
use App\Modules\Notifications\Services\DatabaseAppointmentNotifier;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class NotificationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            AppointmentNotifierInterface::class,
            DatabaseAppointmentNotifier::class,
        );
    }

    public function boot(): void
    {
        Event::listen(AppointmentBooked::class, SendAppointmentBookedNotification::class);
        Event::listen(AppointmentStatusChanged::class, SendAppointmentStatusChangedNotification::class);
    }
}
