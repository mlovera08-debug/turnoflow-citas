<?php

namespace App\Modules\Appointments\Repositories;

use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Contracts\AppointmentWriterInterface;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Models\Appointment;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentAppointmentRepository implements AppointmentReaderInterface, AppointmentWriterInterface
{
    public function findById(int $id): ?Appointment
    {
        return Appointment::query()
            ->with(['service', 'specialist'])
            ->find($id);
    }

    public function findByReferenceAndEmail(string $referenceCode, string $email): ?Appointment
    {
        return Appointment::query()
            ->with(['service', 'specialist'])
            ->where('reference_code', mb_strtoupper(trim($referenceCode)))
            ->whereRaw('LOWER(client_email) = ?', [mb_strtolower(trim($email))])
            ->first();
    }

    public function findBlockingForSpecialistOnDate(int $specialistId, CarbonInterface $date): Collection
    {
        return Appointment::query()
            ->where('specialist_id', $specialistId)
            ->whereIn('status', AppointmentStatus::blockingValues())
            ->where('starts_at', '<', $date->copy()->endOfDay())
            ->where('ends_at', '>', $date->copy()->startOfDay())
            ->orderBy('starts_at')
            ->get();
    }

    public function hasOverlappingAppointment(int $specialistId, CarbonInterface $startsAt, CarbonInterface $endsAt): bool
    {
        return Appointment::query()
            ->where('specialist_id', $specialistId)
            ->whereIn('status', AppointmentStatus::blockingValues())
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    public function paginateFiltered(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        return Appointment::query()
            ->with(['service', 'specialist'])
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $query->where(function ($subQuery) use ($term): void {
                    $subQuery->where('reference_code', 'like', $term)
                        ->orWhere('client_name', 'like', $term)
                        ->orWhere('client_email', 'like', $term);
                });
            })
            ->when(! empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(! empty($filters['specialist_id']), fn ($query) => $query->where('specialist_id', (int) $filters['specialist_id']))
            ->when(! empty($filters['date']), fn ($query) => $query->whereDate('starts_at', (string) $filters['date']))
            ->orderByDesc('starts_at')
            ->paginate($perPage);
    }

    public function countByStatus(): array
    {
        $counts = Appointment::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $result = ['total' => 0];

        foreach (AppointmentStatus::cases() as $status) {
            $count = (int) ($counts[$status->value] ?? 0);
            $result[$status->value] = $count;
            $result['total'] += $count;
        }

        return $result;
    }

    public function create(array $attributes): Appointment
    {
        $appointment = Appointment::query()->create($attributes);

        return $appointment->load(['service', 'specialist']);
    }

    public function updateStatus(Appointment $appointment, AppointmentStatus $status, ?string $reason = null): Appointment
    {
        $appointment->update([
            'status' => $status,
            'cancelled_reason' => $reason ?? $appointment->cancelled_reason,
        ]);

        return $appointment->fresh(['service', 'specialist']) ?? $appointment;
    }
}
