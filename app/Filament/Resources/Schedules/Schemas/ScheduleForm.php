<?php

namespace App\Filament\Resources\Schedules\Schemas;

use App\Models\Schedule;
use App\Models\User;
use App\Models\WorkOrder;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('work_order_id')
                    ->label('Klus / storingsaanvraag')
                    ->options(fn (): array => WorkOrder::query()
                        ->with('maintenanceRequest')
                        ->orderBy('id')
                        ->get()
                        ->mapWithKeys(fn (WorkOrder $workOrder): array => [
                            $workOrder->id => '#'.$workOrder->id.' - '
                                .($workOrder->activities ?? 'Geen werkzaamheden')
                                .' | '
                                .($workOrder->maintenanceRequest?->description ?? 'Geen omschrijving'),
                        ])
                        ->all())
                    ->searchable()
                    ->required(),

                DateTimePicker::make('start_time')
                    ->label('Begintijd')
                    ->live()
                    ->required(),

                DateTimePicker::make('end_time')
                    ->label('Eindtijd')
                    ->live()
                    ->required(),

                Select::make('technician_id')
                    ->label('Monteur')
                    ->options(function (Get $get, ?Schedule $record): array {
                        $query = User::query()
                            ->whereHas('role', fn (Builder $query): Builder => $query->where('name', 'Maintenance'));

                        $startTime = $get('start_time');
                        $endTime = $get('end_time');

                        if ($startTime && $endTime) {
                            $query->whereDoesntHave('schedules', function (Builder $scheduleQuery) use ($startTime, $endTime, $record): void {
                                $scheduleQuery
                                    ->where('start_time', '<', $endTime)
                                    ->where('end_time', '>', $startTime);

                                if ($record !== null) {
                                    $scheduleQuery->where('id', '<>', $record->getKey());
                                }
                            });
                        }

                        return $query->orderBy('name')->pluck('name', 'id')->all();
                    })
                    ->searchable()
                    ->required(),
            ]);
    }
}
