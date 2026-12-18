<?php

namespace App\Modules\Web\Providers;

use App\Modules\Web\Livewire\Admin\AppointmentsManager;
use App\Modules\Web\Livewire\Admin\SchedulesManager;
use App\Modules\Web\Livewire\Admin\ServicesManager;
use App\Modules\Web\Livewire\Admin\SpecialistsManager;
use App\Modules\Web\Livewire\AppointmentLookup;
use App\Modules\Web\Livewire\BookingWizard;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class WebServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Livewire::component('web.booking-wizard', BookingWizard::class);
        Livewire::component('web.appointment-lookup', AppointmentLookup::class);
        Livewire::component('web.admin.appointments-manager', AppointmentsManager::class);
        Livewire::component('web.admin.services-manager', ServicesManager::class);
        Livewire::component('web.admin.specialists-manager', SpecialistsManager::class);
        Livewire::component('web.admin.schedules-manager', SchedulesManager::class);
    }
}
