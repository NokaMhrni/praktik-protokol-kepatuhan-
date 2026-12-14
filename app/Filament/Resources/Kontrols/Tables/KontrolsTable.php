<?php

namespace App\Filament\Resources\Kontrols\Tables;

use App\Enums\StatusKontrol;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class KontrolsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultGroup(Group::make('standar.nama')->label('Standar')->collapsible())
            ->defaultSort('id')
            ->columns([
                TextColumn::make('kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('judul')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('kategori')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('bukti_count')
                    ->label('Bukti')
                    ->counts('bukti')
                    ->icon(Heroicon::OutlinedPaperClip),
                TextColumn::make('pemilik.name')
                    ->label('Pemilik')
                    ->toggleable(),
                TextColumn::make('terakhir_ditinjau')
                    ->label('Ditinjau')
                    ->date('d M Y')
                    ->placeholder('Belum')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('standar')->relationship('standar', 'nama'),
                SelectFilter::make('status')->options(StatusKontrol::class)->multiple(),
                SelectFilter::make('kategori')->options([
                    'Organisasi' => 'Organisasi',
                    'Orang' => 'Orang',
                    'Fisik' => 'Fisik',
                    'Teknologi' => 'Teknologi',
                    'Perlindungan data' => 'Perlindungan data',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('ubahStatus')
                        ->label('Ubah status')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->schema([
                            Select::make('status')->options(StatusKontrol::class)->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update([
                            'status' => $data['status'],
                            'terakhir_ditinjau' => now(),
                        ]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
