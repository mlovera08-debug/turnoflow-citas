<?php

namespace App\Modules\Notifications\Services;

use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Models\Appointment;
use App\Modules\Notifications\Contracts\AppointmentNotifierInterface;
use App\Modules\Notifications\Models\AppointmentNotification;
use Illuminate\Support\Facades\Log;

class DatabaseAppointmentNotifier implements AppointmentNotifierInterface
{
    public function notifyBooked(Appointment $appointment): void
    {
        $appointment->loadMissing(['service', 'specialist']);

        $subject = "Reserva registrada ({$appointment->reference_code})";
        $message = sprintf(
            'Hola %s, tu turno para %s con %s fue registrado para el %s a las %s.',
            $appointment->client_name,
            $appointment->service?->name ?? 'Servicio',
            $appointment->specialist?->name ?? 'Especialista',
            $appointment->starts_at->format('d/m/Y'),
            $appointment->starts_at->format('H:i'),
        );

        $this->record($appointment, $subject, $message);
    }

    public function notifyStatusChanged(Appointment $appointment, AppointmentStatus $previousStatus): void
    {
        $appointment->loadMissing(['service', 'specialist']);

        $subject = "Actualización de turno ({$appointment->reference_code})";
        $message = sprintf(
            'Tu cita %s pasó de "%s" a "%s". Fecha: %s %s.',
            $appointment->reference_code,
            $previousStatus->label(),
            $appointment->status->label(),
            $appointment->starts_at->format('d/m/Y'),
            $appointment->starts_at->format('H:i'),
        );

        $this->record($appointment, $subject, $message);
    }

    private function record(Appointment $appointment, string $subject, string $message): void
    {
        AppointmentNotification::query()->create([
            'appointment_id' => $appointment->id,
            'channel' => 'system',
            'recipient' => $appointment->client_email,
            'subject' => $subject,
            'message' => $message,
            'sent_at' => now(),
        ]);

        Log::info("[AppointmentNotification] {$subject}", [
            'appointment_id' => $appointment->id,
            'recipient' => $appointment->client_email,
            'message' => $message,
        ]);
    }
}
