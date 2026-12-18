<?php

namespace App\Modules\Schedules\Models;

use App\Modules\Schedules\Enums\DayOfWeek;
use App\Modules\Specialists\Models\Specialist;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'specialist_id',
    'day_of_week',
    'start_time',
    'end_time',
    'break_start',
    'break_end',
    'is_active',
])]
class WorkingSchedule extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => DayOfWeek::class,
            'is_active' => 'boolean',
        ];
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class);
    }
}
