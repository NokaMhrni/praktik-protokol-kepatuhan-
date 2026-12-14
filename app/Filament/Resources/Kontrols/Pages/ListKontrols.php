<?php

namespace App\Filament\Resources\Kontrols\Pages;

use App\Filament\Resources\Kontrols\KontrolResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKontrols extends ListRecords
{
    protected static string $resource = KontrolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
