<?php

namespace App\Services;

use App\Models\Temuan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Mengirim pesan WhatsApp ke tim keamanan lewat gateway internal
 * setiap ada temuan kritis baru.
 */
class NotifikasiWhatsApp
{
    public function temuanKritis(Temuan $temuan): void
    {
        if (! config('services.wa_gateway.aktif')) {
            return;
        }

        $pesan = "[TEMUAN KRITIS] {$temuan->judul}\n"
            ."Aset: ".($temuan->aset?->nama ?? '-')."\n"
            ."Tenggat: ".$temuan->tenggat?->format('d M Y');

        try {
            Http::withToken(config('services.wa_gateway.token'))
                ->timeout(5)
                ->post(config('services.wa_gateway.url'), [
                    'to' => config('services.wa_gateway.nomor_tim_keamanan'),
                    'message' => $pesan,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim notifikasi WhatsApp', ['error' => $e->getMessage()]);
        }
    }
}
