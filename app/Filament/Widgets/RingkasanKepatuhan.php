<?php

namespace App\Filament\Widgets;

use App\Enums\StatusKontrol;
use App\Enums\TingkatRisiko;
use App\Models\Aset;
use App\Models\Kontrol;
use App\Models\Temuan;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanKepatuhan extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $berlaku = Kontrol::where('status', '!=', StatusKontrol::TidakBerlaku)->count();
        $patuh = Kontrol::where('status', StatusKontrol::Patuh)->count();
        $persen = $berlaku > 0 ? (int) round($patuh / $berlaku * 100) : 0;

        $aktif = Temuan::aktif()->count();
        $kritis = Temuan::aktif()->where('tingkat', TingkatRisiko::Kritis)->count();
        $lewat = Temuan::aktif()->whereDate('tenggat', '<', now())->count();
        $asetPdp = Aset::where('data_pribadi', true)->count();

        return [
            Stat::make('Tingkat kepatuhan', "{$persen}%")
                ->description("{$patuh} dari {$berlaku} kontrol sudah patuh")
                ->descriptionIcon(Heroicon::OutlinedShieldCheck)
                ->color($persen >= 80 ? 'success' : ($persen >= 50 ? 'warning' : 'danger')),
            Stat::make('Temuan aktif', $aktif)
                ->description("{$kritis} di antaranya kritis")
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color($kritis > 0 ? 'danger' : 'gray'),
            Stat::make('Lewat tenggat', $lewat)
                ->description('Temuan yang belum selesai melewati batas waktu')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color($lewat > 0 ? 'warning' : 'success'),
            Stat::make('Aset berisi data pribadi', $asetPdp)
                ->description('Masuk cakupan UU PDP')
                ->descriptionIcon(Heroicon::OutlinedIdentification)
                ->color('info'),
        ];
    }
}
