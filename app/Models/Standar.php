<?php

namespace App\Models;

use App\Enums\StatusKontrol;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Standar extends Model
{
    protected $table = 'standar';

    protected $fillable = ['kode', 'nama', 'versi', 'deskripsi'];

    public function kontrol(): HasMany
    {
        return $this->hasMany(Kontrol::class);
    }

    /** Persentase kontrol yang sudah patuh (kontrol "tidak berlaku" tidak dihitung). */
    public function persentaseKepatuhan(): int
    {
        $berlaku = $this->kontrol()->where('status', '!=', StatusKontrol::TidakBerlaku)->count();

        if ($berlaku === 0) {
            return 0;
        }

        $patuh = $this->kontrol()->where('status', StatusKontrol::Patuh)->count();

        return (int) round($patuh / $berlaku * 100);
    }
}
