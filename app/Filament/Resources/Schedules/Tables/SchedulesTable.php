<?php

namespace App\Filament\Resources\Schedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('start_time')
                    ->label('Datum en begintijd')
                    ->dateTime('d-m-Y H:i')
                    ->sortable(),

                TextColumn::make('end_time')
                    ->label('Eindtijd')
                    ->dateTime('d-m-Y H:i')
                    ->sortable(),

                TextColumn::make('technician.name')
                    ->label('Monteur')
                    ->searchable(),

                TextColumn::make('workOrder.activities')
                    ->label('Werkzaamheden')
                    ->limit(60),

                TextColumn::make('workOrder.maintenanceRequest.description')
                    ->label('Storingsaanvraag')
                    ->limit(60),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
