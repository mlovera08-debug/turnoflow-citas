<?php

namespace App\Modules\Appointments\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Confirmed => 'Confirmada',
            self::Completed => 'Completada',
            self::Cancelled => 'Cancelada',
            self::NoShow => 'No asistió',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Confirmed => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::Completed => 'bg-sky-100 text-sky-800 border-sky-200',
            self::Cancelled => 'bg-rose-100 text-rose-800 border-rose-200',
            self::NoShow => 'bg-slate-200 text-slate-700 border-slate-300',
        };
    }

    public function blocksAvailability(): bool
    {
        return match ($this) {
            self::Pending, self::Confirmed => true,
            self::Completed, self::Cancelled, self::NoShow => false,
        };
    }

    /**
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Completed, self::Cancelled, self::NoShow],
            self::Completed, self::Cancelled, self::NoShow => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /**
     * @return array<int, string>
     */
    public static function blockingValues(): array
    {
        return [
            self::Pending->value,
            self::Confirmed->value,
        ];
    }
}
