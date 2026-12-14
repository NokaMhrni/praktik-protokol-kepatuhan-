<?php

namespace App\Filament\Resources\Asets;

use App\Filament\Resources\Asets\Pages\CreateAset;
use App\Filament\Resources\Asets\Pages\EditAset;
use App\Filament\Resources\Asets\Pages\ListAsets;
use App\Filament\Resources\Asets\Pages\ViewAset;
use App\Filament\Resources\Asets\Schemas\AsetForm;
use App\Filament\Resources\Asets\Schemas\AsetInfolist;
use App\Filament\Resources\Asets\Tables\AsetsTable;
use App\Models\Aset;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AsetResource extends Resource
{
    protected static ?string $model = Aset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

    protected static string|UnitEnum|null $navigationGroup = 'Risiko';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'aset';

    protected static ?string $pluralModelLabel = 'aset';

    protected static ?string $navigationLabel = 'Aset TI';

    protected static ?string $slug = 'aset';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return AsetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AsetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AsetsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAsets::route('/'),
            'create' => CreateAset::route('/create'),
            'view' => ViewAset::route('/{record}'),
            'edit' => EditAset::route('/{record}/edit'),
        ];
    }
}
