<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

#[Fillable(['work_order_id', 'technician_id', 'start_time', 'end_time'])]
class Schedule extends Model
{
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public static function hasTechnicianConflict(
        int $technicianId,
        string $startTime,
        string $endTime,
        ?int $ignoreScheduleId = null,
    ): bool {
        $query = static::query()
            ->where('technician_id', $technicianId)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($ignoreScheduleId !== null) {
            $query->where('id', '<>', $ignoreScheduleId);
        }

        return $query->exists();
    }

    protected static function booted(): void
    {
        static::saving(function (Schedule $schedule): void {
            if (! $schedule->technician_id || ! $schedule->start_time || ! $schedule->end_time) {
                return;
            }

            if ($schedule->start_time->greaterThanOrEqualTo($schedule->end_time)) {
                throw ValidationException::withMessages([
                    'end_time' => 'De eindtijd moet na de begintijd liggen.',
                ]);
            }

            if (static::hasTechnicianConflict(
                (int) $schedule->technician_id,
                $schedule->start_time->toDateTimeString(),
                $schedule->end_time->toDateTimeString(),
                $schedule->exists ? (int) $schedule->getKey() : null,
            )) {
                throw ValidationException::withMessages([
                    'technician_id' => 'Deze monteur is al ingepland tijdens dit tijdvak.',
                ]);
            }
        });

        static::saved(function (Schedule $schedule): void {
            $schedule->workOrder()->update([
                'technician_id' => $schedule->technician_id,
                'date' => $schedule->start_time->toDateString(),
            ]);
        });
    }
}
