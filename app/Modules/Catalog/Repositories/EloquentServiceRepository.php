<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Catalog\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class EloquentServiceRepository implements ServiceRepositoryInterface
{
    public function allActive(): Collection
    {
        return Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function all(): Collection
    {
        return Service::query()
            ->withCount('specialists')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Service
    {
        return Service::query()->find($id);
    }

    public function save(ServiceData $data, ?Service $service = null): Service
    {
        $record = $service ?? new Service;

        $baseSlug = Str::slug($data->name);
        $slug = $baseSlug;
        $suffix = 1;

        while (
            Service::query()
                ->where('slug', $slug)
                ->when($record->exists, fn ($query) => $query->where('id', '!=', $record->id))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $record->fill([
            'name' => $data->name,
            'slug' => $slug,
            'description' => $data->description,
            'duration_minutes' => $data->durationMinutes,
            'price_cents' => $data->priceCents,
            'color' => $data->color,
            'is_active' => $data->isActive,
        ]);
        $record->save();

        return $record->refresh();
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
