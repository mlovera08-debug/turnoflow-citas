<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Appointments\Actions\BookAppointmentAction;
use App\Modules\Appointments\Actions\TransitionAppointmentStatusAction;
use App\Modules\Appointments\DTOs\BookAppointmentData;
use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Catalog\Actions\SaveServiceAction;
use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Schedules\Actions\SaveWeeklyScheduleAction;
use App\Modules\Schedules\DTOs\WorkingScheduleData;
use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Actions\SaveSpecialistAction;
use App\Modules\Specialists\DTOs\SpecialistData;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@turnoflow.local'],
            [
                'name' => 'Administrador',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $saveService = app(SaveServiceAction::class);
        $saveSpecialist = app(SaveSpecialistAction::class);
        $saveSchedule = app(SaveWeeklyScheduleAction::class);
        $bookAppointment = app(BookAppointmentAction::class);
        $transitionStatus = app(TransitionAppointmentStatusAction::class);

        $service1 = $saveService->execute(new ServiceData(
            name: 'Consulta General',
            description: 'Evaluación inicial personalizada y plan de seguimiento.',
            durationMinutes: 30,
            priceCents: 2500,
            color: '#0f766e',
        ));

        $service2 = $saveService->execute(new ServiceData(
            name: 'Asesoría Especializada',
            description: 'Sesión profunda enfocada en diagnóstico y estrategia.',
            durationMinutes: 45,
            priceCents: 4000,
            color: '#1d4ed8',
        ));

        $service3 = $saveService->execute(new ServiceData(
            name: 'Evaluación Integral',
            description: 'Sesión completa de revisión avanzada y recomendaciones.',
            durationMinutes: 60,
            priceCents: 5500,
            color: '#7c3aed',
        ));

        $service4 = $saveService->execute(new ServiceData(
            name: 'Control Rápido',
            description: 'Revisión breve de seguimiento o entrega de resultados.',
            durationMinutes: 20,
            priceCents: 1500,
            color: '#d97706',
        ));

        $specialist1 = $saveSpecialist->execute(new SpecialistData(
            name: 'Dra. Camila Rojas',
            specialty: 'Atención Integral',
            email: 'camila.rojas@turnoflow.local',
            phone: '+591 71001122',
            avatarColor: '#0f766e',
            serviceIds: [$service1->id, $service2->id, $service3->id, $service4->id],
        ));

        $specialist2 = $saveSpecialist->execute(new SpecialistData(
            name: 'Lic. Mateo Vargas',
            specialty: 'Consultoría Técnica',
            email: 'mateo.vargas@turnoflow.local',
            phone: '+591 72003344',
            avatarColor: '#1d4ed8',
            serviceIds: [$service1->id, $service2->id, $service4->id],
        ));

        $specialist3 = $saveSpecialist->execute(new SpecialistData(
            name: 'Dra. Sofía Méndez',
            specialty: 'Diagnóstico Avanzado',
            email: 'sofia.mendez@turnoflow.local',
            phone: '+591 73005566',
            avatarColor: '#7c3aed',
            serviceIds: [$service2->id, $service3->id],
        ));

        foreach ([$specialist1, $specialist2, $specialist3] as $index => $specialist) {
            $weekly = [];
            foreach (DayOfWeek::cases() as $day) {
                $isWorkDay = in_array($day, [
                    DayOfWeek::Monday,
                    DayOfWeek::Tuesday,
                    DayOfWeek::Wednesday,
                    DayOfWeek::Thursday,
                    DayOfWeek::Friday,
                ], true) || ($index === 0 && $day === DayOfWeek::Saturday);

                $weekly[] = new WorkingScheduleData(
                    dayOfWeek: $day,
                    startTime: '09:00',
                    endTime: $day === DayOfWeek::Saturday ? '13:00' : '17:00',
                    breakStart: $day === DayOfWeek::Saturday ? null : '13:00',
                    breakEnd: $day === DayOfWeek::Saturday ? null : '14:00',
                    isActive: $isWorkDay,
                );
            }
            $saveSchedule->execute($specialist->id, $weekly);
        }

        $nextWorkday = now()->addDay()->startOfDay();
        while ($nextWorkday->isWeekend()) {
            $nextWorkday->addDay();
        }

        $demo1 = $bookAppointment->execute(new BookAppointmentData(
            serviceId: $service1->id,
            specialistId: $specialist1->id,
            startsAt: $nextWorkday->copy()->setTime(9, 30),
            clientName: 'Carlos Mendoza',
            clientEmail: 'carlos@ejemplo.com',
            clientPhone: '+591 70123456',
            notes: 'Primera visita',
        ));
        $transitionStatus->execute($demo1, AppointmentStatus::Confirmed);

        $bookAppointment->execute(new BookAppointmentData(
            serviceId: $service2->id,
            specialistId: $specialist2->id,
            startsAt: $nextWorkday->copy()->setTime(10, 30),
            clientName: 'Lucía Fernández',
            clientEmail: 'lucia@ejemplo.com',
            clientPhone: '+591 70987654',
            notes: 'Consulta de seguimiento',
        ));
    }
}
