<?php

namespace App\Filament\Resources\Temuans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TemuanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('judul')->columnSpanFull()->weight('bold'),
                        TextEntry::make('deskripsi')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('tingkat')->label('Tingkat risiko')->badge(),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('sumber'),
                        TextEntry::make('aset.nama')->label('Aset terdampak')->placeholder('-'),
                        TextEntry::make('kontrol.label')->label('Kontrol terkait')->placeholder('-'),
                        TextEntry::make('penanggungJawab.name')->label('Penanggung jawab')->placeholder('-'),
                        TextEntry::make('tenggat')->date('d M Y')->placeholder('-'),
                        TextEntry::make('diselesaikan_pada')->label('Diselesaikan')->dateTime('d M Y H:i')->placeholder('-'),
                        TextEntry::make('created_at')->label('Dicatat')->dateTime('d M Y H:i'),
                    ]),
            ]);
    }
}
