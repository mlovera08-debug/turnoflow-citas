<?php

namespace App\Modules\Appointments\Models;

use App\Modules\Appointments\Enums\AppointmentStatus;
use App\Modules\Catalog\Models\Service;
use App\Modules\Notifications\Models\AppointmentNotification;
use App\Modules\Specialists\Models\Specialist;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'reference_code',
    'service_id',
    'specialist_id',
    'client_name',
    'client_email',
    'client_phone',
    'notes',
    'starts_at',
    'ends_at',
    'status',
    'cancelled_reason',
])]
class Appointment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => AppointmentStatus::class,
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppointmentNotification::class);
    }
}
