<?php

namespace App\Models;

use App\Enums\StatusKontrol;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kontrol extends Model
{
    protected $table = 'kontrol';

    protected $fillable = [
        'standar_id', 'kode', 'judul', 'deskripsi', 'kategori',
        'status', 'pemilik_id', 'tenggat', 'terakhir_ditinjau',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusKontrol::class,
            'tenggat' => 'date',
            'terakhir_ditinjau' => 'date',
        ];
    }

    public function standar(): BelongsTo
    {
        return $this->belongsTo(Standar::class);
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(Bukti::class);
    }

    public function temuan(): HasMany
    {
        return $this->hasMany(Temuan::class);
    }

    public function getLabelAttribute(): string
    {
        return "{$this->kode} {$this->judul}";
    }
}
