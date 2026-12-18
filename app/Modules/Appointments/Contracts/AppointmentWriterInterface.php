<?php

namespace App\Modules\Appointments\Contracts;

use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Models\Appointment;

interface AppointmentWriterInterface
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Appointment;

    public function updateStatus(Appointment $appointment, AppointmentStatus $status, ?string $reason = null): Appointment;
}
