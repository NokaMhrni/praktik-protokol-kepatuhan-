<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TingkatRisiko: string implements HasLabel, HasColor
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';
    case Kritis = 'kritis';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Rendah => 'gray',
            self::Sedang => 'info',
            self::Tinggi => 'warning',
            self::Kritis => 'danger',
        };
    }

    /** Batas waktu perbaikan (hari) sesuai kebijakan internal PT DevSecOps. */
    public function batasHari(): int
    {
        return match ($this) {
            self::Kritis => 7,
            self::Tinggi => 30,
            self::Sedang => 90,
            self::Rendah => 180,
        };
    }
}
