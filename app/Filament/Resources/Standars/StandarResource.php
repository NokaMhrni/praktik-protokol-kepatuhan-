<?php

namespace App\Filament\Resources\Standars;

use App\Filament\Resources\Standars\Pages\CreateStandar;
use App\Filament\Resources\Standars\Pages\EditStandar;
use App\Filament\Resources\Standars\Pages\ListStandars;
use App\Filament\Resources\Standars\Pages\ViewStandar;
use App\Filament\Resources\Standars\Schemas\StandarForm;
use App\Filament\Resources\Standars\Schemas\StandarInfolist;
use App\Filament\Resources\Standars\Tables\StandarsTable;
use App\Models\Standar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StandarResource extends Resource
{
    protected static ?string $model = Standar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Kepatuhan';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'standar';

    protected static ?string $pluralModelLabel = 'standar';

    protected static ?string $navigationLabel = 'Standar & regulasi';

    protected static ?string $slug = 'standar';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return StandarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StandarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StandarsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStandars::route('/'),
            'create' => CreateStandar::route('/create'),
            'view' => ViewStandar::route('/{record}'),
            'edit' => EditStandar::route('/{record}/edit'),
        ];
    }
}
