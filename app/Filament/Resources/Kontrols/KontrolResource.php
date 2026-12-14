<?php

namespace App\Filament\Resources\Kontrols;

use App\Filament\Resources\Kontrols\Pages\CreateKontrol;
use App\Filament\Resources\Kontrols\Pages\EditKontrol;
use App\Filament\Resources\Kontrols\Pages\ListKontrols;
use App\Filament\Resources\Kontrols\Pages\ViewKontrol;
use App\Filament\Resources\Kontrols\RelationManagers\BuktiRelationManager;
use App\Filament\Resources\Kontrols\Schemas\KontrolForm;
use App\Filament\Resources\Kontrols\Schemas\KontrolInfolist;
use App\Filament\Resources\Kontrols\Tables\KontrolsTable;
use App\Models\Kontrol;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KontrolResource extends Resource
{
    protected static ?string $model = Kontrol::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Kepatuhan';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'kontrol';

    protected static ?string $pluralModelLabel = 'kontrol';

    protected static ?string $navigationLabel = 'Kontrol';

    protected static ?string $slug = 'kontrol';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return KontrolForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KontrolInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KontrolsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            BuktiRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKontrols::route('/'),
            'create' => CreateKontrol::route('/create'),
            'view' => ViewKontrol::route('/{record}'),
            'edit' => EditKontrol::route('/{record}/edit'),
        ];
    }
}
