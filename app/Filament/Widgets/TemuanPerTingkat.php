<?php

namespace App\Filament\Widgets;

use App\Enums\TingkatRisiko;
use App\Models\Temuan;
use Filament\Widgets\ChartWidget;

class TemuanPerTingkat extends ChartWidget
{
    protected ?string $heading = 'Temuan aktif per tingkat risiko';

    protected ?string $description = 'Terbuka dan dalam perbaikan';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $tingkat = [TingkatRisiko::Kritis, TingkatRisiko::Tinggi, TingkatRisiko::Sedang, TingkatRisiko::Rendah];

        return [
            'datasets' => [[
                'data' => array_map(fn ($t) => Temuan::aktif()->where('tingkat', $t)->count(), $tingkat),
                'backgroundColor' => ['#dc2626', '#f59e0b', '#0ea5e9', '#9ca3af'],
            ]],
            'labels' => array_map(fn ($t) => $t->getLabel(), $tingkat),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
            'plugins' => ['legend' => ['position' => 'right']],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
