<?php

namespace App\Models;

use App\Enums\StatusTemuan;
use App\Enums\SumberTemuan;
use App\Enums\TingkatRisiko;
use App\Services\NotifikasiWhatsApp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Temuan extends Model
{
    protected $table = 'temuan';

    protected $fillable = [
        'judul', 'deskripsi', 'tingkat', 'status', 'sumber',
        'aset_id', 'kontrol_id', 'penanggung_jawab_id', 'tenggat', 'diselesaikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tingkat' => TingkatRisiko::class,
            'status' => StatusTemuan::class,
            'sumber' => SumberTemuan::class,
            'tenggat' => 'date',
            'diselesaikan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Temuan $temuan) {
            // Tenggat otomatis mengikuti tingkat risiko kalau belum diisi.
            if (! $temuan->tenggat && $temuan->tingkat) {
                $temuan->tenggat = now()->addDays($temuan->tingkat->batasHari());
            }

            if ($temuan->status === StatusTemuan::Selesai && ! $temuan->diselesaikan_pada) {
                $temuan->diselesaikan_pada = now();
            }
        });

        static::created(function (Temuan $temuan) {
            if ($temuan->tingkat === TingkatRisiko::Kritis) {
                app(NotifikasiWhatsApp::class)->temuanKritis($temuan);
            }
        });
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', [StatusTemuan::Terbuka, StatusTemuan::DalamPerbaikan]);
    }

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class);
    }

    public function kontrol(): BelongsTo
    {
        return $this->belongsTo(Kontrol::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function lewatTenggat(): bool
    {
        return $this->status->masihAktif() && $this->tenggat?->isPast();
    }
}
