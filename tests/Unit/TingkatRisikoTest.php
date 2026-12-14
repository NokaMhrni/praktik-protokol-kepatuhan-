<?php

namespace Tests\Unit;

use App\Enums\StatusTemuan;
use App\Enums\TingkatRisiko;
use PHPUnit\Framework\TestCase;

class TingkatRisikoTest extends TestCase
{
    public function test_batas_hari_perbaikan_sesuai_kebijakan(): void
    {
        $this->assertSame(7, TingkatRisiko::Kritis->batasHari());
        $this->assertSame(30, TingkatRisiko::Tinggi->batasHari());
        $this->assertSame(90, TingkatRisiko::Sedang->batasHari());
        $this->assertSame(180, TingkatRisiko::Rendah->batasHari());
    }

    public function test_status_aktif(): void
    {
        $this->assertTrue(StatusTemuan::Terbuka->masihAktif());
        $this->assertTrue(StatusTemuan::DalamPerbaikan->masihAktif());
        $this->assertFalse(StatusTemuan::Selesai->masihAktif());
        $this->assertFalse(StatusTemuan::Diterima->masihAktif());
    }
}
