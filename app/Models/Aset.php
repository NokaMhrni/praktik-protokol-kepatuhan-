<?php

namespace App\Models;

use App\Enums\JenisAset;
use App\Enums\Klasifikasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = [
        'nama', 'jenis', 'klasifikasi', 'data_pribadi', 'lokasi', 'pemilik_id', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisAset::class,
            'klasifikasi' => Klasifikasi::class,
            'data_pribadi' => 'boolean',
        ];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function temuan(): HasMany
    {
        return $this->hasMany(Temuan::class);
    }
}
