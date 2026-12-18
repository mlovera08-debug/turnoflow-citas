<?php

namespace App\Modules\Web\Livewire\Admin;

use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Schedules\Actions\SaveWeeklyScheduleAction;
use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Actions\SaveSpecialistAction;
use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use App\Modules\Specialists\DTOs\SpecialistData;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class SpecialistsManager extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $specialty = '';

    public string $email = '';

    public string $phone = '';

    public string $bio = '';

    public string $avatarColor = '#1d4ed8';

    public bool $isActive = true;

    /** @var array<int, int|string> */
    public array $selectedServiceIds = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    private SpecialistRepositoryInterface $specialists;

    private ServiceRepositoryInterface $services;

    public function boot(
        SpecialistRepositoryInterface $specialists,
        ServiceRepositoryInterface $services,
    ): void {
        $this->specialists = $specialists;
        $this->services = $services;
    }

    public function edit(int $specialistId): void
    {
        $specialist = $this->specialists->findById($specialistId);

        if ($specialist === null) {
            return;
        }

        $this->editingId = $specialist->id;
        $this->name = $specialist->name;
        $this->specialty = $specialist->specialty;
        $this->email = $specialist->email;
        $this->phone = (string) ($specialist->phone ?? '');
        $this->bio = (string) ($specialist->bio ?? '');
        $this->avatarColor = $specialist->avatar_color;
        $this->isActive = $specialist->is_active;
        $this->selectedServiceIds = $specialist->services->pluck('id')->all();
        $this->flashMessage = null;
        $this->errorMessage = null;
    }

    public function resetForm(): void
    {
        $this->reset([
            'editingId',
            'name',
            'specialty',
            'email',
            'phone',
            'bio',
            'selectedServiceIds',
            'flashMessage',
            'errorMessage',
        ]);
        $this->avatarColor = '#1d4ed8';
        $this->isActive = true;
    }

    public function save(SaveSpecialistAction $saveSpecialist, SaveWeeklyScheduleAction $saveSchedule): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'specialty' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('specialists', 'email')->ignore($this->editingId),
            ],
            'phone' => ['nullable', 'string', 'max:35'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatarColor' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'isActive' => ['boolean'],
            'selectedServiceIds' => ['array'],
            'selectedServiceIds.*' => ['integer', 'exists:services,id'],
        ]);

        $isNew = $this->editingId === null;
        $existing = $this->editingId !== null ? $this->specialists->findById($this->editingId) : null;

        $saved = $saveSpecialist->execute(new SpecialistData(
            name: trim($validated['name']),
            specialty: trim($validated['specialty']),
            email: mb_strtolower(trim($validated['email'])),
            phone: trim((string) ($validated['phone'] ?? '')) ?: null,
            bio: trim((string) ($validated['bio'] ?? '')) ?: null,
            avatarColor: $validated['avatarColor'],
            isActive: (bool) $validated['isActive'],
            serviceIds: array_map('intval', $validated['selectedServiceIds'] ?? []),
        ), $existing);

        if ($isNew) {
            $defaultSchedules = [];
            foreach (DayOfWeek::cases() as $day) {
                $isWorkDay = in_array($day, [
                    DayOfWeek::Monday,
                    DayOfWeek::Tuesday,
                    DayOfWeek::Wednesday,
                    DayOfWeek::Thursday,
                    DayOfWeek::Friday,
                ], true);

                $defaultSchedules[] = new WorkingScheduleData(
                    dayOfWeek: $day,
                    startTime: '09:00',
                    endTime: '17:00',
                    breakStart: '13:00',
                    breakEnd: '14:00',
                    isActive: $isWorkDay,
                );
            }
            $saveSchedule->execute($saved->id, $defaultSchedules);
        }

        $this->resetForm();
        $this->flashMessage = "Especialista \"{$saved->name}\" guardado correctamente.";
    }

    public function delete(int $specialistId): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $specialist = $this->specialists->findById($specialistId);

        if ($specialist === null) {
            return;
        }

        if ($specialist->appointments()->exists()) {
            $this->errorMessage = 'No se puede eliminar un especialista con citas históricas; puedes desactivarlo.';

            return;
        }

        $this->specialists->delete($specialist);
        $this->flashMessage = 'Especialista eliminado correctamente.';
    }

    public function render(): View
    {
        return view('livewire.admin.specialists-manager', [
            'specialistsList' => $this->specialists->all(),
            'servicesList' => $this->services->all(),
        ]);
    }
}
