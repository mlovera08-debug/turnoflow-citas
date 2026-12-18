<?php

namespace App\Modules\Specialists\Repositories;

use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use App\Modules\Specialists\DTOs\SpecialistData;
use App\Modules\Specialists\Models\Specialist;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentSpecialistRepository implements SpecialistRepositoryInterface
{
    public function allActive(): Collection
    {
        return Specialist::query()
            ->where('is_active', true)
            ->with('services')
            ->orderBy('name')
            ->get();
    }

    public function allActiveForService(int $serviceId): Collection
    {
        return Specialist::query()
            ->where('is_active', true)
            ->whereHas('services', fn ($query) => $query->where('services.id', $serviceId))
            ->orderBy('name')
            ->get();
    }

    public function all(): Collection
    {
        return Specialist::query()
            ->with('services')
            ->withCount('appointments')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Specialist
    {
        return Specialist::query()->with('services')->find($id);
    }

    public function save(SpecialistData $data, ?Specialist $specialist = null): Specialist
    {
        return DB::transaction(function () use ($data, $specialist): Specialist {
            $record = $specialist ?? new Specialist;

            $record->fill([
                'name' => $data->name,
                'specialty' => $data->specialty,
                'email' => $data->email,
                'phone' => $data->phone,
                'bio' => $data->bio,
                'avatar_color' => $data->avatarColor,
                'is_active' => $data->isActive,
            ]);
            $record->save();

            $record->services()->sync($data->serviceIds);

            return $record->fresh(['services']) ?? $record;
        });
    }

    public function delete(Specialist $specialist): void
    {
        $specialist->delete();
    }
}
