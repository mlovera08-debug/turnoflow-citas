<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Appointments\Actions\BookAppointmentAction;
use App\Modules\Appointments\DTOs\BookAppointmentData;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Models\Appointment;
use App\Modules\Catalog\Actions\SaveServiceAction;
use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Schedules\Actions\SaveWeeklyScheduleAction;
use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Actions\SaveSpecialistAction;
use App\Modules\Specialists\DTOs\SpecialistData;
use App\Modules\Web\Livewire\Admin\AppointmentsManager;
use App\Modules\Web\Livewire\Admin\ServicesManager;
use App\Modules\Web\Livewire\AppointmentLookup;
use App\Modules\Web\Livewire\BookingWizard;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WebBookingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_and_admin_requires_authentication(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('TurnoFlow');
        $this->get(route('appointments.lookup'))->assertOk()->assertSee('Consultar o cancelar mi turno');
        $this->get(route('admin.login'))->assertOk()->assertSee('Acceso Administrativo');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_client_can_book_and_cancel_appointment_via_livewire_components(): void
    {
        $service = app(SaveServiceAction::class)->execute(new ServiceData(
            name: 'Asesoría Web',
            description: 'Sesión online',
            durationMinutes: 30,
            priceCents: 2000,
        ));

        $specialist = app(SaveSpecialistAction::class)->execute(new SpecialistData(
            name: 'Lic. Diego Paz',
            specialty: 'Consultor',
            email: 'diego@turnoflow.test',
            serviceIds: [$service->id],
        ));

        $date = Carbon::tomorrow()->startOfDay();
        app(SaveWeeklyScheduleAction::class)->execute($specialist->id, [
            new WorkingScheduleData(
                dayOfWeek: DayOfWeek::from($date->dayOfWeekIso),
                startTime: '09:00',
                endTime: '12:00',
                isActive: true,
            ),
        ]);

        Livewire::test(BookingWizard::class)
            ->call('selectService', $service->id)
            ->call('selectSpecialist', $specialist->id)
            ->set('selectedDate', $date->format('Y-m-d'))
            ->call('selectSlot', $date->copy()->setTime(10, 0)->toIso8601String())
            ->set('clientName', 'Laura Gómez')
            ->set('clientEmail', 'laura@correo.test')
            ->set('clientPhone', '70011223')
            ->call('confirmBooking')
            ->assertHasNoErrors()
            ->assertSee('¡Turno reservado con éxito!');

        $appointment = Appointment::query()->where('client_email', 'laura@correo.test')->firstOrFail();

        Livewire::test(AppointmentLookup::class)
            ->set('referenceCode', $appointment->reference_code)
            ->set('clientEmail', 'laura@correo.test')
            ->call('search')
            ->assertSee('Laura Gómez')
            ->call('cancelAppointment')
            ->assertSee('Tu turno ha sido cancelado correctamente.');

        $this->assertSame(AppointmentStatus::Cancelled, $appointment->fresh()->status);
    }

    public function test_authenticated_admin_can_manage_appointments_and_services(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@turnoflow.test',
        ]);

        $service = app(SaveServiceAction::class)->execute(new ServiceData(
            name: 'Consulta Base',
            description: null,
            durationMinutes: 30,
            priceCents: 1500,
        ));

        $specialist = app(SaveSpecialistAction::class)->execute(new SpecialistData(
            name: 'Dra. Elena Ríos',
            specialty: 'General',
            email: 'elena@turnoflow.test',
            serviceIds: [$service->id],
        ));

        $date = Carbon::tomorrow()->startOfDay();
        app(SaveWeeklyScheduleAction::class)->execute($specialist->id, [
            new WorkingScheduleData(
                dayOfWeek: DayOfWeek::from($date->dayOfWeekIso),
                startTime: '09:00',
                endTime: '12:00',
                isActive: true,
            ),
        ]);

        $appointment = app(BookAppointmentAction::class)->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $date->copy()->setTime(9, 30),
            clientName: 'Jorge Castro',
            clientEmail: 'jorge@correo.test',
        ));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Gestión de Citas y Turnos');

        Livewire::actingAs($admin)
            ->test(AppointmentsManager::class)
            ->call('changeStatus', $appointment->id, AppointmentStatus::Confirmed->value)
            ->assertSee("Cita {$appointment->reference_code} actualizada a Confirmada.");

        $this->assertSame(AppointmentStatus::Confirmed, $appointment->fresh()->status);

        Livewire::actingAs($admin)
            ->test(ServicesManager::class)
            ->set('name', 'Nuevo Servicio VIP')
            ->set('durationMinutes', 60)
            ->set('price', '75.00')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Nuevo Servicio VIP');
    }
}
