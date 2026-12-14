<?php

namespace App\Filament\Resources\Buktis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BuktiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema(static::fields(withKontrol: true)),
            ]);
    }

    /** Dipakai juga oleh relation manager di halaman kontrol. */
    public static function fields(bool $withKontrol = false): array
    {
        return array_values(array_filter([
            $withKontrol
                ? Select::make('kontrol_id')
                    ->label('Kontrol')
                    ->relationship('kontrol', 'judul')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->kode} {$record->judul}")
                    ->searchable(['kode', 'judul'])
                    ->preload()
                    ->required()
                    ->columnSpanFull()
                : null,
            TextInput::make('judul')
                ->required()
                ->maxLength(255),
            DatePicker::make('tanggal')
                ->default(now())
                ->required(),
            FileUpload::make('berkas')
                ->disk('local')
                ->directory('bukti')
                ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg'])
                ->maxSize(5120)
                ->helperText('PDF, PNG, atau JPG. Maksimal 5 MB.')
                ->columnSpanFull(),
            Textarea::make('catatan')
                ->rows(3)
                ->columnSpanFull(),
            Hidden::make('diunggah_oleh_id')
                ->default(fn () => auth()->id()),
        ]));
    }
}
