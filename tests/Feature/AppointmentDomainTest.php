<?php

namespace Tests\Feature;

use App\Modules\Appointments\Actions\BookAppointmentAction;
use App\Modules\Appointments\Actions\TransitionAppointmentStatusAction;
use App\Modules\Appointments\Contracts\AvailabilityCalculatorInterface;
use App\Modules\Appointments\DTOs\BookAppointmentData;
use App\Modules\Appointments\DTOs\TimeSlot;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Appointments\Exceptions\InvalidStatusTransitionException;
use App\Modules\Appointments\Exceptions\SlotUnavailableException;
use App\Modules\Catalog\Actions\SaveServiceAction;
use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Catalog\Models\Service;
use App\Modules\Notifications\Models\AppointmentNotification;
use App\Modules\Schedules\Actions\CreateTimeOffAction;
use App\Modules\Schedules\Actions\SaveWeeklyScheduleAction;
use App\Modules\Schedules\DTOs\TimeOffData;
use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Actions\SaveSpecialistAction;
use App\Modules\Specialists\DTOs\SpecialistData;
use App\Modules\Specialists\Models\Specialist;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentDomainTest extends TestCase
{
    use RefreshDatabase;

    private function seedServiceAndSpecialist(): array
    {
        $service = app(SaveServiceAction::class)->execute(new ServiceData(
            name: 'Consulta Dental',
            description: 'Revisión general',
            durationMinutes: 30,
            priceCents: 3000,
        ));

        $specialist = app(SaveSpecialistAction::class)->execute(new SpecialistData(
            name: 'Dr. Luis Vega',
            specialty: 'Odontología',
            email: 'luis@clinica.test',
            serviceIds: [$service->id],
        ));

        $targetDate = Carbon::tomorrow()->startOfDay();
        $day = DayOfWeek::from($targetDate->dayOfWeekIso);

        app(SaveWeeklyScheduleAction::class)->execute($specialist->id, [
            new WorkingScheduleData(
                dayOfWeek: $day,
                startTime: '09:00',
                endTime: '12:00',
                breakStart: '10:30',
                breakEnd: '11:00',
                isActive: true,
            ),
        ]);

        return [$service, $specialist, $targetDate];
    }

    public function test_availability_calculator_excludes_breaks_time_offs_and_booked_slots(): void
    {
        /** @var Service $service */
        /** @var Specialist $specialist */
        /** @var Carbon $targetDate */
        [$service, $specialist, $targetDate] = $this->seedServiceAndSpecialist();

        app(CreateTimeOffAction::class)->execute(new TimeOffData(
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(11, 0),
            endsAt: $targetDate->copy()->setTime(12, 0),
            reason: 'Reunión interna',
        ));

        app(BookAppointmentAction::class)->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(9, 0),
            clientName: 'María López',
            clientEmail: 'maria@correo.test',
        ));

        $slots = app(AvailabilityCalculatorInterface::class)->availableSlots($specialist, $service, $targetDate);
        $labels = array_map(static fn (TimeSlot $slot): string => $slot->label, $slots);

        $this->assertNotContains('09:00', $labels);
        $this->assertNotContains('09:15', $labels);
        $this->assertContains('09:30', $labels);
        $this->assertContains('10:00', $labels);
        $this->assertNotContains('10:15', $labels);
        $this->assertNotContains('10:30', $labels);
        $this->assertNotContains('11:00', $labels);
    }

    public function test_booking_prevents_double_booking_and_dispatches_notification(): void
    {
        [$service, $specialist, $targetDate] = $this->seedServiceAndSpecialist();
        $book = app(BookAppointmentAction::class);

        $appointment = $book->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(9, 30),
            clientName: 'Pedro Salas',
            clientEmail: 'pedro@correo.test',
        ));

        $this->assertStringStartsWith('TRN-', $appointment->reference_code);
        $this->assertSame(AppointmentStatus::Pending, $appointment->status);
        $this->assertSame(1, AppointmentNotification::query()->where('appointment_id', $appointment->id)->count());

        $this->expectException(SlotUnavailableException::class);

        $book->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(9, 45),
            clientName: 'Otro Cliente',
            clientEmail: 'otro@correo.test',
        ));
    }

    public function test_status_transitions_are_enforced_and_cancellation_frees_slot(): void
    {
        [$service, $specialist, $targetDate] = $this->seedServiceAndSpecialist();
        $book = app(BookAppointmentAction::class);
        $transition = app(TransitionAppointmentStatusAction::class);

        $appointment = $book->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(9, 0),
            clientName: 'Sofía Ruiz',
            clientEmail: 'sofia@correo.test',
        ));

        $confirmed = $transition->execute($appointment, AppointmentStatus::Confirmed);
        $this->assertSame(AppointmentStatus::Confirmed, $confirmed->status);

        $cancelled = $transition->execute($confirmed, AppointmentStatus::Cancelled, 'Reprogramado');
        $this->assertSame(AppointmentStatus::Cancelled, $cancelled->status);

        $rebooked = $book->execute(new BookAppointmentData(
            serviceId: $service->id,
            specialistId: $specialist->id,
            startsAt: $targetDate->copy()->setTime(9, 0),
            clientName: 'Nuevo Cliente',
            clientEmail: 'nuevo@correo.test',
        ));
        $this->assertSame(AppointmentStatus::Pending, $rebooked->status);

        $this->expectException(InvalidStatusTransitionException::class);
        $transition->execute($cancelled, AppointmentStatus::Completed);
    }
}
