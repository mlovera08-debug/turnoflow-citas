<?php

namespace App\Modules\Web\Livewire\Admin;

use App\Modules\Catalog\Actions\SaveServiceAction;
use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Catalog\DTOs\ServiceData;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ServicesManager extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public int $durationMinutes = 30;

    public string $price = '25.00';

    public string $color = '#0f766e';

    public bool $isActive = true;

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    private ServiceRepositoryInterface $services;

    public function boot(ServiceRepositoryInterface $services): void
    {
        $this->services = $services;
    }

    public function edit(int $serviceId): void
    {
        $service = $this->services->findById($serviceId);

        if ($service === null) {
            return;
        }

        $this->editingId = $service->id;
        $this->name = $service->name;
        $this->description = (string) ($service->description ?? '');
        $this->durationMinutes = $service->duration_minutes;
        $this->price = number_format($service->price_cents / 100, 2, '.', '');
        $this->color = $service->color;
        $this->isActive = $service->is_active;
        $this->flashMessage = null;
        $this->errorMessage = null;
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'description', 'flashMessage', 'errorMessage']);
        $this->durationMinutes = 30;
        $this->price = '25.00';
        $this->color = '#0f766e';
        $this->isActive = true;
    }

    public function save(SaveServiceAction $saveService): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'durationMinutes' => ['required', 'integer', 'min:10', 'max:480'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'isActive' => ['boolean'],
        ]);

        $existing = $this->editingId !== null ? $this->services->findById($this->editingId) : null;
        $priceCents = (int) round(((float) $validated['price']) * 100);

        $saved = $saveService->execute(new ServiceData(
            name: trim($validated['name']),
            description: trim((string) ($validated['description'] ?? '')) ?: null,
            durationMinutes: (int) $validated['durationMinutes'],
            priceCents: $priceCents,
            color: $validated['color'],
            isActive: (bool) $validated['isActive'],
        ), $existing);

        $this->resetForm();
        $this->flashMessage = "Servicio \"{$saved->name}\" guardado correctamente.";
    }

    public function toggleActive(int $serviceId, SaveServiceAction $saveService): void
    {
        $service = $this->services->findById($serviceId);

        if ($service === null) {
            return;
        }

        $saveService->execute(new ServiceData(
            name: $service->name,
            description: $service->description,
            durationMinutes: $service->duration_minutes,
            priceCents: $service->price_cents,
            color: $service->color,
            isActive: ! $service->is_active,
        ), $service);
    }

    public function delete(int $serviceId): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $service = $this->services->findById($serviceId);

        if ($service === null) {
            return;
        }

        if ($service->appointments()->exists()) {
            $this->errorMessage = 'No se puede eliminar un servicio que ya tiene citas registradas; puedes desactivarlo.';

            return;
        }

        $this->services->delete($service);
        $this->flashMessage = 'Servicio eliminado correctamente.';
    }

    public function render(): View
    {
        return view('livewire.admin.services-manager', [
            'servicesList' => $this->services->all(),
        ]);
    }
}
