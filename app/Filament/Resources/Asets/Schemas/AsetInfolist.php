<?php

namespace App\Filament\Resources\Asets\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AsetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('nama')->weight('bold')->columnSpanFull(),
                        TextEntry::make('jenis'),
                        TextEntry::make('klasifikasi')->label('Klasifikasi data')->badge(),
                        IconEntry::make('data_pribadi')->label('Data pribadi')->boolean(),
                        TextEntry::make('lokasi')->placeholder('-'),
                        TextEntry::make('pemilik.name')->label('Pemilik aset')->placeholder('-'),
                        TextEntry::make('temuan_aktif')
                            ->label('Temuan aktif')
                            ->state(fn ($record) => $record->temuan()->aktif()->count()),
                        TextEntry::make('keterangan')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
