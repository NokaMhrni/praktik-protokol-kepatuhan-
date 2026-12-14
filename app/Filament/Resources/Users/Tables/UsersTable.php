<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\Peran;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->description(fn ($record) => $record->jabatan),
                TextColumn::make('email')->searchable(),
                TextColumn::make('peran')->badge(),
                TextColumn::make('created_at')->label('Dibuat')->date('d M Y')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('peran')->options(Peran::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
