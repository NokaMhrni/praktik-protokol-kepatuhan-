<?php

namespace App\Filament\Resources\Kontrols\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KontrolInfolist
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
                        TextEntry::make('standar.nama')->label('Standar'),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('judul')->columnSpanFull()->weight('bold'),
                        TextEntry::make('deskripsi')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('kategori')->placeholder('-'),
                        TextEntry::make('pemilik.name')->label('Pemilik kontrol')->placeholder('-'),
                        TextEntry::make('tenggat')->label('Target selesai')->date('d M Y')->placeholder('-'),
                        TextEntry::make('terakhir_ditinjau')->label('Terakhir ditinjau')->date('d M Y')->placeholder('Belum pernah'),
                    ]),
            ]);
    }
}
