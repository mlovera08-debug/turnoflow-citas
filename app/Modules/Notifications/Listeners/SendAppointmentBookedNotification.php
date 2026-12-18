<?php

namespace App\Modules\Notifications\Listeners;

use App\Modules\Appointments\Events\AppointmentBooked;
use App\Modules\Notifications\Contracts\AppointmentNotifierInterface;

class SendAppointmentBookedNotification
{
    public function __construct(
        private readonly AppointmentNotifierInterface $notifier,
    ) {}

    public function handle(AppointmentBooked $event): void
    {
        $this->notifier->notifyBooked($event->appointment);
    }
}
