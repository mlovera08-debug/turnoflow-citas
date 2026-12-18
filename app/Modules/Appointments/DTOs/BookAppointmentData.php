<?php

namespace App\Modules\Appointments\DTOs;

use Carbon\CarbonInterface;

final readonly class BookAppointmentData
{
    public function __construct(
        public int $serviceId,
        public int $specialistId,
        public CarbonInterface $startsAt,
        public string $clientName,
        public string $clientEmail,
        public ?string $clientPhone = null,
        public ?string $notes = null,
    ) {}
}
