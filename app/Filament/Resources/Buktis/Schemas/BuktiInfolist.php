<?php

namespace App\Filament\Resources\Buktis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BuktiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('judul')->weight('bold')->columnSpanFull(),
                        TextEntry::make('kontrol.label')->label('Kontrol')->columnSpanFull(),
                        TextEntry::make('tanggal')->date('d M Y'),
                        TextEntry::make('pengunggah.name')->label('Diunggah oleh')->placeholder('-'),
                        TextEntry::make('berkas')->placeholder('Tidak ada berkas')
                            ->formatStateUsing(fn ($state) => basename((string) $state)),
                        TextEntry::make('catatan')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
