<?php

namespace App\Modules\Appointments\Actions;

use App\Modules\Appointments\Contracts\AppointmentWriterInterface;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Events\AppointmentStatusChanged;
use App\Modules\Appointments\Exceptions\InvalidStatusTransitionException;
use App\Modules\Appointments\Models\Appointment;

class TransitionAppointmentStatusAction
{
    public function __construct(
        private readonly AppointmentWriterInterface $writer,
    ) {}

    public function execute(Appointment $appointment, AppointmentStatus $nextStatus, ?string $reason = null): Appointment
    {
        $previousStatus = $appointment->status;

        if (! $previousStatus->canTransitionTo($nextStatus)) {
            throw new InvalidStatusTransitionException(
                "No se puede cambiar una cita en estado '{$previousStatus->label()}' a '{$nextStatus->label()}'."
            );
        }

        $updated = $this->writer->updateStatus($appointment, $nextStatus, $reason);

        AppointmentStatusChanged::dispatch($updated, $previousStatus);

        return $updated;
    }
}
