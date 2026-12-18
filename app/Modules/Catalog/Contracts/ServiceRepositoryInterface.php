<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Catalog\Models\Service;
use Illuminate\Support\Collection;

interface ServiceRepositoryInterface
{
    /**
     * @return Collection<int, Service>
     */
    public function allActive(): Collection;

    /**
     * @return Collection<int, Service>
     */
    public function all(): Collection;

    public function findById(int $id): ?Service;

    public function save(ServiceData $data, ?Service $service = null): Service;

    public function delete(Service $service): void;
}
