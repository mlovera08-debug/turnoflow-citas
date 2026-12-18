<?php

namespace App\Modules\Specialists\DTOs;

final readonly class SpecialistData
{
    /**
     * @param  array<int, int>  $serviceIds
     */
    public function __construct(
        public string $name,
        public string $specialty,
        public string $email,
        public ?string $phone = null,
        public ?string $bio = null,
        public string $avatarColor = '#1d4ed8',
        public bool $isActive = true,
        public array $serviceIds = [],
    ) {}
}
