<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['maintenance_request_id', 'technician_id', 'activities', 'date', 'status'])]
class WorkOrder extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function maintenanceRequest(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function schedule(): HasOne
    {
        return $this->hasOne(Schedule::class);
    }
}
