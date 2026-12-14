<?php

namespace App\Filament\Resources\Standars\Schemas;

use App\Models\Standar;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StandarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('kode')->badge()->color('gray'),
                        TextEntry::make('nama')->weight('bold'),
                        TextEntry::make('versi')->placeholder('-'),
                        TextEntry::make('deskripsi')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('kontrol_count')
                            ->label('Jumlah kontrol')
                            ->state(fn (Standar $record) => $record->kontrol()->count()),
                        TextEntry::make('kepatuhan')
                            ->label('Tingkat kepatuhan')
                            ->state(fn (Standar $record) => $record->persentaseKepatuhan().'%')
                            ->badge()
                            ->color(fn (Standar $record) => match (true) {
                                $record->persentaseKepatuhan() >= 80 => 'success',
                                $record->persentaseKepatuhan() >= 50 => 'warning',
                                default => 'danger',
                            }),
                    ]),
            ]);
    }
}
