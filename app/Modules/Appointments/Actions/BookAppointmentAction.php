<?php

namespace App\Modules\Appointments\Actions;

use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Contracts\AppointmentWriterInterface;
use App\Modules\Appointments\Contracts\AvailabilityCalculatorInterface;
use App\Modules\Appointments\DTOs\BookAppointmentData;
use App\Modules\Appointments\DTOs\TimeSlot;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Events\AppointmentBooked;
use App\Modules\Appointments\Exceptions\SlotUnavailableException;
use App\Modules\Appointments\Models\Appointment;
use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookAppointmentAction
{
    public function __construct(
        private readonly ServiceRepositoryInterface $services,
        private readonly SpecialistRepositoryInterface $specialists,
        private readonly AvailabilityCalculatorInterface $availability,
        private readonly AppointmentReaderInterface $reader,
        private readonly AppointmentWriterInterface $writer,
    ) {}

    public function execute(BookAppointmentData $data): Appointment
    {
        $appointment = DB::transaction(function () use ($data): Appointment {
            $service = $this->services->findById($data->serviceId);
            $specialist = $this->specialists->findById($data->specialistId);

            if ($service === null || ! $service->is_active) {
                throw new SlotUnavailableException('El servicio seleccionado no está disponible.');
            }

            if ($specialist === null || ! $specialist->is_active) {
                throw new SlotUnavailableException('El especialista seleccionado no está disponible.');
            }

            $slots = $this->availability->availableSlots($specialist, $service, $data->startsAt->copy()->startOfDay());

            $matchingSlot = collect($slots)->first(
                fn (TimeSlot $slot): bool => $slot->startsAt->equalTo($data->startsAt)
            );

            if (! $matchingSlot instanceof TimeSlot) {
                throw new SlotUnavailableException('El horario elegido ya no se encuentra disponible. Por favor selecciona otro.');
            }

            if ($this->reader->hasOverlappingAppointment($specialist->id, $matchingSlot->startsAt, $matchingSlot->endsAt)) {
                throw new SlotUnavailableException('Ese turno acaba de ser reservado por otra persona.');
            }

            return $this->writer->create([
                'reference_code' => $this->generateUniqueReferenceCode(),
                'service_id' => $service->id,
                'specialist_id' => $specialist->id,
                'client_name' => trim($data->clientName),
                'client_email' => mb_strtolower(trim($data->clientEmail)),
                'client_phone' => $data->clientPhone !== null ? trim($data->clientPhone) : null,
                'notes' => $data->notes !== null ? trim($data->notes) : null,
                'starts_at' => $matchingSlot->startsAt,
                'ends_at' => $matchingSlot->endsAt,
                'status' => AppointmentStatus::Pending,
            ]);
        });

        AppointmentBooked::dispatch($appointment);

        return $appointment;
    }

    private function generateUniqueReferenceCode(): string
    {
        do {
            $code = 'TRN-'.strtoupper(Str::random(6));
        } while (Appointment::query()->where('reference_code', $code)->exists());

        return $code;
    }
}
