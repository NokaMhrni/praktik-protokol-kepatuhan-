<?php

namespace App\Filament\Resources\Kontrols\RelationManagers;

use App\Filament\Resources\Buktis\Schemas\BuktiForm;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BuktiRelationManager extends RelationManager
{
    protected static string $relationship = 'bukti';

    protected static ?string $title = 'Bukti penerapan';

    protected static ?string $modelLabel = 'bukti';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(BuktiForm::fields());
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('judul')
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('judul')
                    ->searchable()
                    ->wrap()
                    ->icon(fn ($record) => $record->berkas ? Heroicon::OutlinedPaperClip : null),
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('pengunggah.name')->label('Diunggah oleh'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah bukti'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
