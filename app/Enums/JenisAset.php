<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum JenisAset: string implements HasLabel
{
    case Aplikasi = 'aplikasi';
    case Server = 'server';
    case Database = 'database';
    case LayananCloud = 'layanan_cloud';
    case Perangkat = 'perangkat';

    public function getLabel(): string
    {
        return match ($this) {
            self::Aplikasi => 'Aplikasi',
            self::Server => 'Server',
            self::Database => 'Database',
            self::LayananCloud => 'Layanan cloud',
            self::Perangkat => 'Perangkat kerja',
        };
    }
}
