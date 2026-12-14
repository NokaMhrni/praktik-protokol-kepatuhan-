<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusKontrol: string implements HasLabel, HasColor
{
    case Belum = 'belum';
    case Sebagian = 'sebagian';
    case Patuh = 'patuh';
    case TidakBerlaku = 'tidak_berlaku';

    public function getLabel(): string
    {
        return match ($this) {
            self::Belum => 'Belum diterapkan',
            self::Sebagian => 'Sebagian',
            self::Patuh => 'Patuh',
            self::TidakBerlaku => 'Tidak berlaku',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Belum => 'danger',
            self::Sebagian => 'warning',
            self::Patuh => 'success',
            self::TidakBerlaku => 'gray',
        };
    }
}
