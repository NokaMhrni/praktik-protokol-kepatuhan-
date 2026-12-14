<?php

namespace App\Filament\Resources\Temuans\Schemas;

use App\Enums\StatusTemuan;
use App\Enums\SumberTemuan;
use App\Enums\TingkatRisiko;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TemuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Temuan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('deskripsi')
                            ->rows(4)
                            ->helperText('Jelaskan apa yang ditemukan, dampaknya, dan cara mengulanginya.')
                            ->columnSpanFull(),
                        Select::make('tingkat')
                            ->label('Tingkat risiko')
                            ->options(TingkatRisiko::class)
                            ->default(TingkatRisiko::Sedang)
                            ->helperText('Tenggat otomatis: kritis 7 hari, tinggi 30, sedang 90, rendah 180.')
                            ->required(),
                        Select::make('sumber')
                            ->options(SumberTemuan::class)
                            ->default(SumberTemuan::AuditInternal)
                            ->required(),
                    ]),
                Section::make('Penanganan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status')
                            ->options(StatusTemuan::class)
                            ->default(StatusTemuan::Terbuka)
                            ->required(),
                        Select::make('penanggung_jawab_id')
                            ->label('Penanggung jawab')
                            ->relationship('penanggungJawab', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('aset_id')
                            ->label('Aset terdampak')
                            ->relationship('aset', 'nama')
                            ->searchable()
                            ->preload(),
                        Select::make('kontrol_id')
                            ->label('Kontrol terkait')
                            ->relationship('kontrol', 'judul')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->kode} {$record->judul}")
                            ->searchable(['kode', 'judul'])
                            ->preload(),
                        DatePicker::make('tenggat')
                            ->helperText('Kosongkan untuk mengikuti batas tingkat risiko.'),
                    ]),
            ]);
    }
}
