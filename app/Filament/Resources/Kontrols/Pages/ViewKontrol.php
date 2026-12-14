<?php

namespace App\Filament\Resources\Kontrols\Pages;

use App\Filament\Resources\Kontrols\KontrolResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKontrol extends ViewRecord
{
    protected static string $resource = KontrolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
