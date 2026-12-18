<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Contracts\ServiceRepositoryInterface;
use App\Modules\Catalog\DTOs\ServiceData;
use App\Modules\Catalog\Models\Service;

class SaveServiceAction
{
    public function __construct(
        private readonly ServiceRepositoryInterface $services,
    ) {}

    public function execute(ServiceData $data, ?Service $service = null): Service
    {
        return $this->services->save($data, $service);
    }
}
