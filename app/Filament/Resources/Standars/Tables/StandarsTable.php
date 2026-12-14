<?php

namespace App\Filament\Resources\Standars\Tables;

use App\Models\Standar;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StandarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')->badge()->color('gray')->searchable(),
                TextColumn::make('nama')->searchable()->wrap(),
                TextColumn::make('versi'),
                TextColumn::make('kontrol_count')->label('Kontrol')->counts('kontrol'),
                TextColumn::make('kepatuhan')
                    ->label('Kepatuhan')
                    ->state(fn (Standar $record) => $record->persentaseKepatuhan().'%')
                    ->badge()
                    ->color(fn (Standar $record) => match (true) {
                        $record->persentaseKepatuhan() >= 80 => 'success',
                        $record->persentaseKepatuhan() >= 50 => 'warning',
                        default => 'danger',
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
