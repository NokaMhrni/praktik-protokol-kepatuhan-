<?php

namespace App\Filament\Resources\Asets\Schemas;

use App\Enums\JenisAset;
use App\Enums\Klasifikasi;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AsetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('jenis')
                            ->options(JenisAset::class)
                            ->required(),
                        Select::make('klasifikasi')
                            ->label('Klasifikasi data')
                            ->options(Klasifikasi::class)
                            ->default(Klasifikasi::Internal)
                            ->required(),
                        TextInput::make('lokasi')
                            ->maxLength(255)
                            ->placeholder('Ruang server Semarang / AWS ap-southeast-3'),
                        Select::make('pemilik_id')
                            ->label('Pemilik aset')
                            ->relationship('pemilik', 'name')
                            ->searchable()
                            ->preload(),
                        Toggle::make('data_pribadi')
                            ->label('Menyimpan data pribadi')
                            ->helperText('Aktifkan bila aset ini memproses data pribadi (masuk cakupan UU PDP).')
                            ->columnSpanFull(),
                        Textarea::make('keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
