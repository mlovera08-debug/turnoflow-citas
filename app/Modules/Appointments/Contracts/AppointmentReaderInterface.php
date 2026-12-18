<?php

namespace App\Modules\Appointments\Contracts;

use App\Modules\Appointments\Models\Appointment;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AppointmentReaderInterface
{
    public function findById(int $id): ?Appointment;

    public function findByReferenceAndEmail(string $referenceCode, string $email): ?Appointment;

    /**
     * @return Collection<int, Appointment>
     */
    public function findBlockingForSpecialistOnDate(int $specialistId, CarbonInterface $date): Collection;

    public function hasOverlappingAppointment(int $specialistId, CarbonInterface $startsAt, CarbonInterface $endsAt): bool;

    /**
     * @param  array{search?: string, status?: string, specialist_id?: int|null, date?: string|null}  $filters
     */
    public function paginateFiltered(array $filters, int $perPage = 12): LengthAwarePaginator;

    /**
     * @return array<string, int>
     */
    public function countByStatus(): array;
}
