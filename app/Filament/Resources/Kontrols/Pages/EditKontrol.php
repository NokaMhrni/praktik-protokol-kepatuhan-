<?php

namespace App\Filament\Resources\Kontrols\Pages;

use App\Filament\Resources\Kontrols\KontrolResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKontrol extends EditRecord
{
    protected static string $resource = KontrolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
