<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Peran: string implements HasLabel, HasColor
{
    case Admin = 'admin';
    case Auditor = 'auditor';
    case Staf = 'staf';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Admin keamanan',
            self::Auditor => 'Auditor',
            self::Staf => 'Staf',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Auditor => 'info',
            self::Staf => 'gray',
        };
    }
}
