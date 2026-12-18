<?php

namespace App\Modules\Web\Livewire\Admin;

use App\Modules\Appointments\Actions\TransitionAppointmentStatusAction;
use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Exceptions\InvalidStatusTransitionException;
use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentsManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $specialistFilter = '';

    public string $dateFilter = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    private AppointmentReaderInterface $reader;

    private SpecialistRepositoryInterface $specialists;

    public function boot(
        AppointmentReaderInterface $reader,
        SpecialistRepositoryInterface $specialists,
    ): void {
        $this->reader = $reader;
        $this->specialists = $specialists;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSpecialistFilter(): void
    {
        $this->resetPage();
    }

    public function updatingDateFilter(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'statusFilter', 'specialistFilter', 'dateFilter']);
        $this->resetPage();
    }

    public function changeStatus(int $appointmentId, string $nextStatusValue, TransitionAppointmentStatusAction $transition): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $appointment = $this->reader->findById($appointmentId);

        if ($appointment === null) {
            $this->errorMessage = 'No se encontró la cita solicitada.';

            return;
        }

        $nextStatus = AppointmentStatus::tryFrom($nextStatusValue);

        if ($nextStatus === null) {
            $this->errorMessage = 'Estado no válido.';

            return;
        }

        try {
            $reason = $nextStatus === AppointmentStatus::Cancelled ? 'Cancelada por administración.' : null;
            $updated = $transition->execute($appointment, $nextStatus, $reason);
            $this->flashMessage = "Cita {$updated->reference_code} actualizada a {$updated->status->label()}.";
        } catch (InvalidStatusTransitionException $exception) {
            $this->errorMessage = $exception->getMessage();
        }
    }

    public function render(): View
    {
        return view('livewire.admin.appointments-manager', [
            'appointments' => $this->reader->paginateFiltered([
                'search' => $this->search,
                'status' => $this->statusFilter,
                'specialist_id' => $this->specialistFilter !== '' ? (int) $this->specialistFilter : null,
                'date' => $this->dateFilter !== '' ? $this->dateFilter : null,
            ]),
            'counts' => $this->reader->countByStatus(),
            'specialistsList' => $this->specialists->all(),
            'statuses' => AppointmentStatus::cases(),
        ]);
    }
}
