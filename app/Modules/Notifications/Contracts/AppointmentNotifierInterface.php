<?php

namespace App\Modules\Notifications\Contracts;

use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Models\Appointment;

interface AppointmentNotifierInterface
{
    public function notifyBooked(Appointment $appointment): void;

    public function notifyStatusChanged(Appointment $appointment, AppointmentStatus $previousStatus): void;
}
