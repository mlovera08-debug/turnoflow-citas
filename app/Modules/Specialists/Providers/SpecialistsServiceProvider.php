<?php

namespace App\Modules\Specialists\Providers;

use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use App\Modules\Specialists\Repositories\EloquentSpecialistRepository;
use Illuminate\Support\ServiceProvider;

class SpecialistsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            SpecialistRepositoryInterface::class,
            EloquentSpecialistRepository::class,
        );
    }
}
