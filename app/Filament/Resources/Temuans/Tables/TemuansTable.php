<?php

namespace App\Filament\Resources\Temuans\Tables;

use App\Enums\StatusTemuan;
use App\Enums\SumberTemuan;
use App\Enums\TingkatRisiko;
use App\Models\Temuan;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TemuansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(fn (Builder $query) => $query
                ->orderByRaw("case when status in ('terbuka', 'dalam_perbaikan') then 0 else 1 end")
                ->orderBy('tenggat'))
            ->columns([
                TextColumn::make('judul')
                    ->searchable()
                    ->wrap()
                    ->description(fn (Temuan $record) => $record->aset?->nama),
                TextColumn::make('tingkat')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('sumber')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('kontrol.kode')
                    ->label('Kontrol')
                    ->toggleable(),
                TextColumn::make('penanggungJawab.name')
                    ->label('Penanggung jawab')
                    ->toggleable(),
                TextColumn::make('tenggat')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn (Temuan $record) => $record->lewatTenggat() ? 'danger' : null)
                    ->icon(fn (Temuan $record) => $record->lewatTenggat() ? Heroicon::OutlinedClock : null)
                    ->tooltip(fn (Temuan $record) => $record->lewatTenggat() ? 'Lewat tenggat' : null),
            ])
            ->filters([
                SelectFilter::make('tingkat')->options(TingkatRisiko::class)->multiple(),
                SelectFilter::make('status')->options(StatusTemuan::class)->multiple(),
                SelectFilter::make('sumber')->options(SumberTemuan::class),
                Filter::make('lewat_tenggat')
                    ->label('Lewat tenggat')
                    ->query(fn (Builder $query) => $query->aktif()->whereDate('tenggat', '<', now())),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('selesai')
                    ->label('Tandai selesai')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Temuan $record) => $record->status->masihAktif())
                    ->action(fn (Temuan $record) => $record->update(['status' => StatusTemuan::Selesai])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
