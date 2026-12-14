<?php

namespace App\Filament\Resources\Buktis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BuktisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('judul')
                    ->searchable()
                    ->wrap()
                    ->icon(fn ($record) => $record->berkas ? Heroicon::OutlinedPaperClip : null),
                TextColumn::make('kontrol.kode')
                    ->label('Kontrol')
                    ->badge()
                    ->color('gray')
                    ->tooltip(fn ($record) => $record->kontrol?->judul),
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('pengunggah.name')->label('Diunggah oleh')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('kontrol')->relationship('kontrol', 'kode')->searchable()->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
