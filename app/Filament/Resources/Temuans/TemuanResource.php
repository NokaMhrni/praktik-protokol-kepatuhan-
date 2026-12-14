<?php

namespace App\Filament\Resources\Temuans;

use App\Enums\TingkatRisiko;
use App\Filament\Resources\Temuans\Pages\CreateTemuan;
use App\Filament\Resources\Temuans\Pages\EditTemuan;
use App\Filament\Resources\Temuans\Pages\ListTemuans;
use App\Filament\Resources\Temuans\Pages\ViewTemuan;
use App\Filament\Resources\Temuans\Schemas\TemuanForm;
use App\Filament\Resources\Temuans\Schemas\TemuanInfolist;
use App\Filament\Resources\Temuans\Tables\TemuansTable;
use App\Models\Temuan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TemuanResource extends Resource
{
    protected static ?string $model = Temuan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|UnitEnum|null $navigationGroup = 'Risiko';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'temuan';

    protected static ?string $pluralModelLabel = 'temuan';

    protected static ?string $navigationLabel = 'Temuan';

    protected static ?string $slug = 'temuan';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function getNavigationBadge(): ?string
    {
        $jumlah = Temuan::aktif()->where('tingkat', TingkatRisiko::Kritis)->count();

        return $jumlah > 0 ? (string) $jumlah : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Temuan kritis yang belum selesai';
    }

    public static function form(Schema $schema): Schema
    {
        return TemuanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TemuanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TemuansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTemuans::route('/'),
            'create' => CreateTemuan::route('/create'),
            'view' => ViewTemuan::route('/{record}'),
            'edit' => EditTemuan::route('/{record}/edit'),
        ];
    }
}
