<?php

use App\Modules\Appointments\Providers\AppointmentsServiceProvider;
use App\Modules\Catalog\Providers\CatalogServiceProvider;
use App\Modules\Notifications\Providers\NotificationsServiceProvider;
use App\Modules\Schedules\Providers\SchedulesServiceProvider;
use App\Modules\Specialists\Providers\SpecialistsServiceProvider;
use App\Modules\Web\Providers\WebServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    CatalogServiceProvider::class,
    SpecialistsServiceProvider::class,
    SchedulesServiceProvider::class,
    AppointmentsServiceProvider::class,
    NotificationsServiceProvider::class,
    WebServiceProvider::class,
];
