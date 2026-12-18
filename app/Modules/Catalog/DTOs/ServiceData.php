<?php

namespace App\Modules\Catalog\DTOs;

final readonly class ServiceData
{
    public function __construct(
        public string $name,
        public ?string $description,
        public int $durationMinutes,
        public int $priceCents,
        public string $color = '#0f766e',
        public bool $isActive = true,
    ) {}
}
