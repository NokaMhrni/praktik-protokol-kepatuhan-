<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Klasifikasi: string implements HasLabel, HasColor
{
    case Publik = 'publik';
    case Internal = 'internal';
    case Rahasia = 'rahasia';
    case SangatRahasia = 'sangat_rahasia';

    public function getLabel(): string
    {
        return match ($this) {
            self::Publik => 'Publik',
            self::Internal => 'Internal',
            self::Rahasia => 'Rahasia',
            self::SangatRahasia => 'Sangat rahasia',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Publik => 'gray',
            self::Internal => 'info',
            self::Rahasia => 'warning',
            self::SangatRahasia => 'danger',
        };
    }
}
