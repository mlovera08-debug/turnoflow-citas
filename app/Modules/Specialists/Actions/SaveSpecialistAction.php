<?php

namespace App\Modules\Specialists\Actions;

use App\Modules\Specialists\Contracts\SpecialistRepositoryInterface;
use App\Modules\Specialists\DTOs\SpecialistData;
use App\Modules\Specialists\Models\Specialist;

class SaveSpecialistAction
{
    public function __construct(
        private readonly SpecialistRepositoryInterface $specialists,
    ) {}

    public function execute(SpecialistData $data, ?Specialist $specialist = null): Specialist
    {
        return $this->specialists->save($data, $specialist);
    }
}
