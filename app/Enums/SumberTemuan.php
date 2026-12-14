<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum SumberTemuan: string implements HasLabel
{
    case AuditInternal = 'audit_internal';
    case Pentest = 'pentest';
    case ScanOtomatis = 'scan_otomatis';
    case LaporanStaf = 'laporan_staf';

    public function getLabel(): string
    {
        return match ($this) {
            self::AuditInternal => 'Audit internal',
            self::Pentest => 'Penetration test',
            self::ScanOtomatis => 'Scan otomatis (pipeline)',
            self::LaporanStaf => 'Laporan staf',
        };
    }
}
