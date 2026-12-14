<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Enums\StatusTemuan;
use App\Enums\TingkatRisiko;
use App\Models\Kontrol;
use App\Models\Temuan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('peran', Peran::Admin)->firstOrFail();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public static function halaman(): array
    {
        return [
            ['/admin'],
            ['/admin/standar'],
            ['/admin/kontrol'],
            ['/admin/bukti'],
            ['/admin/aset'],
            ['/admin/temuan'],
            ['/admin/pengguna'],
            ['/admin/temuan/create'],
            ['/admin/kontrol/create'],
        ];
    }

    #[DataProvider('halaman')]
    public function test_halaman_bisa_dibuka_admin(string $url): void
    {
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public function test_halaman_detail_bisa_dibuka(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/kontrol/'.Kontrol::first()->id)->assertOk();
        $this->get('/admin/temuan/'.Temuan::first()->id)->assertOk();
    }

    public function test_laporan_temuan_bisa_dicetak(): void
    {
        $this->get('/laporan/temuan')->assertRedirect('/admin/login');

        $this->actingAs($this->admin())
            ->get('/laporan/temuan?cari=SQL')
            ->assertOk()
            ->assertSee('SQL injection pada fitur ekspor laporan HRIS');
    }

    public function test_staf_tidak_boleh_mengelola_pengguna(): void
    {
        $staf = User::where('peran', Peran::Staf)->firstOrFail();

        $this->actingAs($staf)->get('/admin/pengguna')->assertForbidden();
    }

    public function test_tenggat_otomatis_mengikuti_tingkat_risiko(): void
    {
        $temuan = Temuan::create([
            'judul' => 'Uji tenggat',
            'tingkat' => TingkatRisiko::Kritis,
            'status' => StatusTemuan::Terbuka,
        ]);

        $this->assertTrue($temuan->tenggat->isSameDay(now()->addDays(7)));
    }
}
