<?php

namespace App\Filament\Resources\Kontrols\Schemas;

use App\Enums\StatusKontrol;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KontrolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kontrol')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('standar_id')
                            ->label('Standar')
                            ->relationship('standar', 'nama')
                            ->required()
                            ->preload(),
                        TextInput::make('kode')
                            ->required()
                            ->maxLength(30)
                            ->placeholder('A.8.24'),
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        Select::make('kategori')
                            ->options([
                                'Organisasi' => 'Organisasi',
                                'Orang' => 'Orang',
                                'Fisik' => 'Fisik',
                                'Teknologi' => 'Teknologi',
                                'Perlindungan data' => 'Perlindungan data',
                            ]),
                        Select::make('pemilik_id')
                            ->label('Pemilik kontrol')
                            ->relationship('pemilik', 'name')
                            ->searchable()
                            ->preload(),
                    ]),
                Section::make('Status penerapan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        ToggleButtons::make('status')
                            ->options(StatusKontrol::class)
                            ->default(StatusKontrol::Belum)
                            ->inline()
                            ->required()
                            ->columnSpanFull(),
                        DatePicker::make('tenggat')
                            ->label('Target selesai'),
                        DatePicker::make('terakhir_ditinjau')
                            ->label('Terakhir ditinjau'),
                    ]),
            ]);
    }
}
