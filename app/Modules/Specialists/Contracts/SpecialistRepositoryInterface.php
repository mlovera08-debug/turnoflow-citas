<?php

namespace App\Modules\Specialists\Contracts;

use App\Modules\Specialists\DTOs\SpecialistData;
use App\Modules\Specialists\Models\Specialist;
use Illuminate\Support\Collection;

interface SpecialistRepositoryInterface
{
    /**
     * @return Collection<int, Specialist>
     */
    public function allActive(): Collection;

    /**
     * @return Collection<int, Specialist>
     */
    public function allActiveForService(int $serviceId): Collection;

    /**
     * @return Collection<int, Specialist>
     */
    public function all(): Collection;

    public function findById(int $id): ?Specialist;

    public function save(SpecialistData $data, ?Specialist $specialist = null): Specialist;

    public function delete(Specialist $specialist): void;
}
