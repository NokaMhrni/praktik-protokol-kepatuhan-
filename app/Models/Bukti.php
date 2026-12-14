<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bukti extends Model
{
    protected $table = 'bukti';

    protected $fillable = ['kontrol_id', 'judul', 'berkas', 'catatan', 'tanggal', 'diunggah_oleh_id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function kontrol(): BelongsTo
    {
        return $this->belongsTo(Kontrol::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh_id');
    }
}
