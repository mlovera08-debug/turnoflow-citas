<?php

namespace App\Modules\Notifications\Listeners;

use App\Modules\Appointments\Events\AppointmentStatusChanged;
use App\Modules\Notifications\Contracts\AppointmentNotifierInterface;

class SendAppointmentStatusChangedNotification
{
    public function __construct(
        private readonly AppointmentNotifierInterface $notifier,
    ) {}

    public function handle(AppointmentStatusChanged $event): void
    {
        $this->notifier->notifyStatusChanged($event->appointment, $event->previousStatus);
    }
}
