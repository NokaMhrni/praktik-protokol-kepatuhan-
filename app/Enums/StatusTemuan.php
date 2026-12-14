<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusTemuan: string implements HasLabel, HasColor
{
    case Terbuka = 'terbuka';
    case DalamPerbaikan = 'dalam_perbaikan';
    case Selesai = 'selesai';
    case Diterima = 'diterima';

    public function getLabel(): string
    {
        return match ($this) {
            self::Terbuka => 'Terbuka',
            self::DalamPerbaikan => 'Dalam perbaikan',
            self::Selesai => 'Selesai',
            self::Diterima => 'Risiko diterima',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Terbuka => 'danger',
            self::DalamPerbaikan => 'warning',
            self::Selesai => 'success',
            self::Diterima => 'gray',
        };
    }

    public function masihAktif(): bool
    {
        return in_array($this, [self::Terbuka, self::DalamPerbaikan], true);
    }
}
