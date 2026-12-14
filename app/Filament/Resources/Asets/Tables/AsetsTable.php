<?php

namespace App\Filament\Resources\Asets\Tables;

use App\Enums\JenisAset;
use App\Enums\Klasifikasi;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AsetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->lokasi),
                TextColumn::make('jenis')->sortable(),
                TextColumn::make('klasifikasi')->badge()->sortable(),
                IconColumn::make('data_pribadi')->label('Data pribadi')->boolean(),
                TextColumn::make('temuan_count')
                    ->label('Temuan aktif')
                    ->counts(['temuan' => fn (Builder $query) => $query->aktif()])
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'gray'),
                TextColumn::make('pemilik.name')->label('Pemilik')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(JenisAset::class),
                SelectFilter::make('klasifikasi')->options(Klasifikasi::class),
                TernaryFilter::make('data_pribadi')->label('Menyimpan data pribadi'),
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
