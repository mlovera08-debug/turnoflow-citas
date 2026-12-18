<?php

namespace App\Modules\Web\Livewire;

use App\Modules\Appointments\Actions\BookAppointmentAction;
use App\Modules\Appointments\Contracts\AvailabilityCalculatorInterface;
use App\Modules\Appointments\DTOs\BookAppointmentData;
use App\Modules\Appointments\DTOs\TimeSlot;
use App\Modules\Appointments\Exceptions\SlotUnavailableException;
use App\Modules\Appointments\Models\Appointment;
use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Catalog\Models\Service;
use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use App\Modules\Specialists\Models\Specialist;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class BookingWizard extends Component
{
    public ?int $selectedServiceId = null;

    public ?int $selectedSpecialistId = null;

    public string $selectedDate = '';

    public ?string $selectedSlot = null;

    public string $clientName = '';

    public string $clientEmail = '';

    public string $clientPhone = '';

    public string $notes = '';

    public ?Appointment $confirmedAppointment = null;

    public ?string $errorMessage = null;

    private ServiceRepositoryInterface $services;

    private SpecialistRepositoryInterface $specialists;

    private AvailabilityCalculatorInterface $availability;

    public function boot(
        ServiceRepositoryInterface $services,
        SpecialistRepositoryInterface $specialists,
        AvailabilityCalculatorInterface $availability,
    ): void {
        $this->services = $services;
        $this->specialists = $specialists;
        $this->availability = $availability;
    }

    public function mount(): void
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function selectService(int $serviceId): void
    {
        $this->selectedServiceId = $serviceId;
        $this->selectedSpecialistId = null;
        $this->selectedSlot = null;
        $this->errorMessage = null;

        $specialists = $this->availableSpecialists;
        if ($specialists->count() === 1) {
            $this->selectedSpecialistId = $specialists->first()?->id;
        }
    }

    public function selectSpecialist(int $specialistId): void
    {
        $this->selectedSpecialistId = $specialistId;
        $this->selectedSlot = null;
        $this->errorMessage = null;
    }

    public function updatedSelectedDate(): void
    {
        $this->selectedSlot = null;
        $this->errorMessage = null;
    }

    public function selectSlot(string $isoStart): void
    {
        $this->selectedSlot = $isoStart;
        $this->errorMessage = null;
    }

    public function confirmBooking(BookAppointmentAction $bookAppointment): void
    {
        $this->errorMessage = null;

        $validated = $this->validate([
            'selectedServiceId' => ['required', 'integer', 'exists:services,id'],
            'selectedSpecialistId' => ['required', 'integer', 'exists:specialists,id'],
            'selectedDate' => ['required', 'date', 'after_or_equal:today'],
            'selectedSlot' => ['required', 'date'],
            'clientName' => ['required', 'string', 'min:3', 'max:120'],
            'clientEmail' => ['required', 'email', 'max:150'],
            'clientPhone' => ['nullable', 'string', 'max:35'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'selectedServiceId.required' => 'Selecciona un servicio.',
            'selectedSpecialistId.required' => 'Selecciona un especialista.',
            'selectedSlot.required' => 'Elige un horario disponible.',
            'clientName.required' => 'Ingresa tu nombre completo.',
            'clientEmail.required' => 'Ingresa tu correo electrónico.',
            'clientEmail.email' => 'El correo electrónico no tiene un formato válido.',
        ]);

        try {
            $this->confirmedAppointment = $bookAppointment->execute(new BookAppointmentData(
                serviceId: (int) $validated['selectedServiceId'],
                specialistId: (int) $validated['selectedSpecialistId'],
                startsAt: Carbon::parse($validated['selectedSlot']),
                clientName: $validated['clientName'],
                clientEmail: $validated['clientEmail'],
                clientPhone: $validated['clientPhone'] !== '' ? $validated['clientPhone'] : null,
                notes: $validated['notes'] !== '' ? $validated['notes'] : null,
            ));
        } catch (SlotUnavailableException $exception) {
            $this->errorMessage = $exception->getMessage();
            $this->selectedSlot = null;
        }
    }

    public function resetBooking(): void
    {
        $this->reset([
            'selectedServiceId',
            'selectedSpecialistId',
            'selectedSlot',
            'clientName',
            'clientEmail',
            'clientPhone',
            'notes',
            'confirmedAppointment',
            'errorMessage',
        ]);
        $this->selectedDate = now()->format('Y-m-d');
    }

    /**
     * @return Collection<int, Service>
     */
    public function getAvailableServicesProperty(): Collection
    {
        return $this->services->allActive();
    }

    public function getSelectedServiceProperty(): ?Service
    {
        if ($this->selectedServiceId === null) {
            return null;
        }

        return $this->services->findById($this->selectedServiceId);
    }

    /**
     * @return Collection<int, Specialist>
     */
    public function getAvailableSpecialistsProperty(): Collection
    {
        if ($this->selectedServiceId === null) {
            return collect();
        }

        return $this->specialists->allActiveForService($this->selectedServiceId);
    }

    public function getSelectedSpecialistProperty(): ?Specialist
    {
        if ($this->selectedSpecialistId === null) {
            return null;
        }

        return $this->specialists->findById($this->selectedSpecialistId);
    }

    /**
     * @return array<int, TimeSlot>
     */
    public function getAvailableSlotsProperty(): array
    {
        $service = $this->selectedService;
        $specialist = $this->selectedSpecialist;

        if ($service === null || $specialist === null || $this->selectedDate === '') {
            return [];
        }

        try {
            $date = Carbon::parse($this->selectedDate)->startOfDay();
        } catch (\Throwable) {
            return [];
        }

        return $this->availability->availableSlots($specialist, $service, $date);
    }

    public function render(): View
    {
        return view('livewire.booking-wizard', [
            'servicesList' => $this->availableServices,
            'specialistsList' => $this->availableSpecialists,
            'selectedService' => $this->selectedService,
            'selectedSpecialist' => $this->selectedSpecialist,
            'availableTimeSlots' => $this->availableSlots,
        ]);
    }
}
