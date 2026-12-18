<?php

namespace App\Modules\Web\Livewire;

use App\Modules\Appointments\Actions\TransitionAppointmentStatusAction;
use App\Modules\Appointments\Contracts\AppointmentReaderInterface;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Exceptions\InvalidStatusTransitionException;
use App\Modules\Appointments\Models\Appointment;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AppointmentLookup extends Component
{
    public string $referenceCode = '';

    public string $clientEmail = '';

    public string $cancellationReason = '';

    public ?Appointment $appointment = null;

    public bool $searched = false;

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    private AppointmentReaderInterface $reader;

    public function boot(AppointmentReaderInterface $reader): void
    {
        $this->reader = $reader;
    }

    public function mount(string $initialCode = '', string $initialEmail = ''): void
    {
        $this->referenceCode = $initialCode;
        $this->clientEmail = $initialEmail;

        if ($this->referenceCode !== '' && $this->clientEmail !== '') {
            $this->search();
        }
    }

    public function search(): void
    {
        $this->feedbackMessage = null;
        $this->errorMessage = null;

        $this->validate([
            'referenceCode' => ['required', 'string', 'min:4', 'max:24'],
            'clientEmail' => ['required', 'email'],
        ], [
            'referenceCode.required' => 'Ingresa el código de tu turno (ej. TRN-XXXXXX).',
            'clientEmail.required' => 'Ingresa el correo con el que reservaste.',
            'clientEmail.email' => 'El correo electrónico no es válido.',
        ]);

        $this->searched = true;
        $this->appointment = $this->reader->findByReferenceAndEmail($this->referenceCode, $this->clientEmail);

        if ($this->appointment !== null) {
            $this->appointment->load(['service', 'specialist', 'notifications']);
        }
    }

    public function cancelAppointment(TransitionAppointmentStatusAction $transition): void
    {
        if ($this->appointment === null) {
            return;
        }

        $this->errorMessage = null;
        $this->feedbackMessage = null;

        try {
            $reason = trim($this->cancellationReason) !== ''
                ? trim($this->cancellationReason)
                : 'Cancelada por el cliente desde la web.';

            $this->appointment = $transition->execute(
                $this->appointment,
                AppointmentStatus::Cancelled,
                $reason,
            );
            $this->appointment->load(['service', 'specialist', 'notifications']);
            $this->cancellationReason = '';
            $this->feedbackMessage = 'Tu turno ha sido cancelado correctamente.';
        } catch (InvalidStatusTransitionException $exception) {
            $this->errorMessage = $exception->getMessage();
        }
    }

    public function render(): View
    {
        return view('livewire.appointment-lookup');
    }
}
