<?php

namespace App\Filament\Resources\Temuans\Pages;

use App\Filament\Resources\Temuans\TemuanResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListTemuans extends ListRecords
{
    protected static string $resource = TemuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak laporan')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('gray')
                ->url(route('laporan.temuan'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
