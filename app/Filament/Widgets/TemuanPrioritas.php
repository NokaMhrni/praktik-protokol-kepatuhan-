<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Temuans\TemuanResource;
use App\Models\Temuan;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TemuanPrioritas extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Temuan yang perlu segera ditangani';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Temuan::query()
                ->aktif()
                ->with(['aset', 'penanggungJawab'])
                ->orderByRaw("case tingkat when 'kritis' then 1 when 'tinggi' then 2 when 'sedang' then 3 else 4 end")
                ->orderBy('tenggat'))
            ->paginated([5])
            ->columns([
                TextColumn::make('judul')->wrap()->description(fn (Temuan $record) => $record->aset?->nama),
                TextColumn::make('tingkat')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('penanggungJawab.name')->label('Penanggung jawab'),
                TextColumn::make('tenggat')
                    ->date('d M Y')
                    ->color(fn (Temuan $record) => $record->lewatTenggat() ? 'danger' : null),
            ])
            ->recordActions([
                Action::make('buka')
                    ->label('Buka')
                    ->url(fn (Temuan $record) => TemuanResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
