<?php

namespace App\Modules\Web\Livewire\Admin;

use App\Modules\Schedules\Actions\CreateTimeOffAction;
use App\Modules\Schedules\Actions\SaveWeeklyScheduleAction;
use App\Modules\Schedules\Contracts\ScheduleRepositoryInterface;
use App\Modules\Schedules\Contracts\TimeOffRepositoryInterface;
use App\Modules\Schedules\DTOs\TimeOffData;
use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Schedules\Models\TimeOff;
use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use InvalidArgumentException;
use Livewire\Component;

class SchedulesManager extends Component
{
    public ?int $selectedSpecialistId = null;

    /** @var array<int, array{is_active: bool, start_time: string, end_time: string, break_start: string, break_end: string}> */
    public array $weeklyForm = [];

    public string $timeOffStart = '';

    public string $timeOffEnd = '';

    public string $timeOffReason = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    private SpecialistRepositoryInterface $specialists;

    private ScheduleRepositoryInterface $schedules;

    private TimeOffRepositoryInterface $timeOffs;

    public function boot(
        SpecialistRepositoryInterface $specialists,
        ScheduleRepositoryInterface $schedules,
        TimeOffRepositoryInterface $timeOffs,
    ): void {
        $this->specialists = $specialists;
        $this->schedules = $schedules;
        $this->timeOffs = $timeOffs;
    }

    public function mount(): void
    {
        $first = $this->specialists->all()->first();
        if ($first !== null) {
            $this->selectedSpecialistId = $first->id;
            $this->loadSchedule();
        }

        $this->timeOffStart = now()->addDay()->format('Y-m-d\T09:00');
        $this->timeOffEnd = now()->addDay()->format('Y-m-d\T18:00');
    }

    public function updatedSelectedSpecialistId(): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;
        $this->loadSchedule();
    }

    public function saveSchedule(SaveWeeklyScheduleAction $saveWeeklySchedule): void
    {
        if ($this->selectedSpecialistId === null) {
            return;
        }

        $this->flashMessage = null;
        $this->errorMessage = null;

        $dtos = [];

        foreach (DayOfWeek::cases() as $day) {
            $row = $this->weeklyForm[$day->value] ?? null;

            if ($row === null) {
                continue;
            }

            $isActive = (bool) ($row['is_active'] ?? false);
            $start = (string) ($row['start_time'] ?? '09:00');
            $end = (string) ($row['end_time'] ?? '17:00');
            $breakStart = trim((string) ($row['break_start'] ?? '')) ?: null;
            $breakEnd = trim((string) ($row['break_end'] ?? '')) ?: null;

            if ($isActive && $end <= $start) {
                $this->errorMessage = "En {$day->label()}, la hora de salida debe ser mayor que la de entrada.";

                return;
            }

            if ($isActive && ($breakStart !== null xor $breakEnd !== null)) {
                $this->errorMessage = "En {$day->label()}, completa inicio y fin de descanso o deja ambos vacíos.";

                return;
            }

            $dtos[] = new WorkingScheduleData(
                dayOfWeek: $day,
                startTime: $start,
                endTime: $end,
                breakStart: $breakStart,
                breakEnd: $breakEnd,
                isActive: $isActive,
            );
        }

        $saveWeeklySchedule->execute($this->selectedSpecialistId, $dtos);
        $this->flashMessage = 'Horario semanal actualizado correctamente.';
    }

    public function addTimeOff(CreateTimeOffAction $createTimeOff): void
    {
        if ($this->selectedSpecialistId === null) {
            return;
        }

        $this->flashMessage = null;
        $this->errorMessage = null;

        $validated = $this->validate([
            'timeOffStart' => ['required', 'date'],
            'timeOffEnd' => ['required', 'date', 'after:timeOffStart'],
            'timeOffReason' => ['nullable', 'string', 'max:200'],
        ], [
            'timeOffEnd.after' => 'La fecha/hora de fin debe ser posterior al inicio.',
        ]);

        try {
            $createTimeOff->execute(new TimeOffData(
                specialistId: $this->selectedSpecialistId,
                startsAt: Carbon::parse($validated['timeOffStart']),
                endsAt: Carbon::parse($validated['timeOffEnd']),
                reason: trim((string) ($validated['timeOffReason'] ?? '')) ?: null,
            ));

            $this->timeOffReason = '';
            $this->flashMessage = 'Bloqueo de horario agregado correctamente.';
        } catch (InvalidArgumentException $exception) {
            $this->errorMessage = $exception->getMessage();
        }
    }

    public function deleteTimeOff(int $timeOffId): void
    {
        $record = TimeOff::query()->find($timeOffId);

        if ($record !== null && $record->specialist_id === $this->selectedSpecialistId) {
            $this->timeOffs->delete($record);
            $this->flashMessage = 'Bloqueo eliminado.';
        }
    }

    private function loadSchedule(): void
    {
        if ($this->selectedSpecialistId === null) {
            $this->weeklyForm = [];

            return;
        }

        $existing = $this->schedules
            ->forSpecialist($this->selectedSpecialistId)
            ->keyBy(fn ($item): int => $item->day_of_week->value);

        $form = [];

        foreach (DayOfWeek::cases() as $day) {
            $record = $existing->get($day->value);

            $form[$day->value] = [
                'is_active' => $record?->is_active ?? false,
                'start_time' => $record?->start_time ?? '09:00',
                'end_time' => $record?->end_time ?? '17:00',
                'break_start' => (string) ($record?->break_start ?? ''),
                'break_end' => (string) ($record?->break_end ?? ''),
            ];
        }

        $this->weeklyForm = $form;
    }

    public function render(): View
    {
        $timeOffsList = $this->selectedSpecialistId !== null
            ? $this->timeOffs->allForSpecialist($this->selectedSpecialistId)
            : collect();

        return view('livewire.admin.schedules-manager', [
            'specialistsList' => $this->specialists->all(),
            'days' => DayOfWeek::cases(),
            'timeOffsList' => $timeOffsList,
        ]);
    }
}
