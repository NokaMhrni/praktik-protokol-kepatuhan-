<?php

namespace App\Filament\Widgets;

use App\Enums\StatusKontrol;
use App\Models\Standar;
use Filament\Widgets\ChartWidget;

class KepatuhanPerStandar extends ChartWidget
{
    protected ?string $heading = 'Status kontrol per standar';

    protected ?string $description = 'Jumlah kontrol menurut status penerapan';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $standar = Standar::with('kontrol')->orderBy('id')->get();

        $warna = [
            StatusKontrol::Patuh->value => '#16a34a',
            StatusKontrol::Sebagian->value => '#f59e0b',
            StatusKontrol::Belum->value => '#dc2626',
            StatusKontrol::TidakBerlaku->value => '#9ca3af',
        ];

        $datasets = [];
        foreach ([StatusKontrol::Patuh, StatusKontrol::Sebagian, StatusKontrol::Belum, StatusKontrol::TidakBerlaku] as $status) {
            $datasets[] = [
                'label' => $status->getLabel(),
                'data' => $standar->map(fn ($s) => $s->kontrol->where('status', $status)->count())->all(),
                'backgroundColor' => $warna[$status->value],
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $standar->pluck('kode')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'scales' => [
                'x' => ['stacked' => true, 'ticks' => ['precision' => 0]],
                'y' => ['stacked' => true],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
