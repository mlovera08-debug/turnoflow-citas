<?php

namespace App\Modules\Catalog\Providers;

use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Catalog\Repositories\EloquentServiceRepository;
use Illuminate\Support\ServiceProvider;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ServiceRepositoryInterface::class,
            EloquentServiceRepository::class,
        );
    }
}
