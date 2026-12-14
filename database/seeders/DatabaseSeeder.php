<?php

namespace Database\Seeders;

use App\Enums\JenisAset;
use App\Enums\Klasifikasi;
use App\Enums\Peran;
use App\Enums\StatusKontrol as K;
use App\Enums\StatusTemuan as S;
use App\Enums\SumberTemuan as Src;
use App\Enums\TingkatRisiko as R;
use App\Models\Aset;
use App\Models\Bukti;
use App\Models\Kontrol;
use App\Models\Standar;
use App\Models\Temuan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh PT DevSecOps. Semua nama, email, dan kejadian di sini fiktif.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------- Pengguna
        $u = [];
        foreach ([
            ['admin', 'Rina Wulandari', Peran::Admin, 'Kepala Keamanan Informasi'],
            ['auditor', 'Bambang Sutrisno', Peran::Auditor, 'Auditor Internal'],
            ['dewi', 'Dewi Lestari', Peran::Staf, 'DevOps Engineer'],
            ['agus', 'Agus Pratama', Peran::Staf, 'Backend Developer'],
            ['sari', 'Sari Puspita', Peran::Staf, 'Staf HR'],
        ] as [$kunci, $nama, $peran, $jabatan]) {
            $u[$kunci] = User::create([
                'name' => $nama,
                'email' => "{$kunci}@ptdevsecops.test",
                'password' => 'password',
                'peran' => $peran,
                'jabatan' => $jabatan,
            ]);
        }

        // ---------------------------------------------------------------- Standar dan kontrol
        $iso = Standar::create([
            'kode' => 'ISO27001',
            'nama' => 'ISO/IEC 27001 Lampiran A',
            'versi' => '2022',
            'deskripsi' => 'Kontrol keamanan informasi yang dipilih PT DevSecOps dari Lampiran A ISO/IEC 27001:2022.',
        ]);
        $pdp = Standar::create([
            'kode' => 'UU-PDP',
            'nama' => 'UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi',
            'versi' => '2022',
            'deskripsi' => 'Kewajiban pengendali data pribadi yang relevan untuk PT DevSecOps.',
        ]);
        $dev = Standar::create([
            'kode' => 'KEB-DEV',
            'nama' => 'Kebijakan Pengembangan Aplikasi Aman PT DevSecOps',
            'versi' => '1.2',
            'deskripsi' => 'Kebijakan internal untuk tim pengembang. Berlaku untuk semua repositori dan pipeline perusahaan.',
        ]);

        $kontrol = [];
        $tambah = function (Standar $s, string $kode, string $judul, string $kategori, K $status, ?User $pemilik, string $desk = '') use (&$kontrol) {
            $kontrol[$kode] = Kontrol::create([
                'standar_id' => $s->id,
                'kode' => $kode,
                'judul' => $judul,
                'deskripsi' => $desk ?: null,
                'kategori' => $kategori,
                'status' => $status,
                'pemilik_id' => $pemilik?->id,
                'terakhir_ditinjau' => $status === K::Belum ? null : now()->subDays(rand(10, 120)),
                'tenggat' => $status === K::Patuh ? null : now()->addDays(rand(20, 150)),
            ]);
        };

        $tambah($iso, 'A.5.1', 'Kebijakan keamanan informasi', 'Organisasi', K::Patuh, $u['admin'], 'Kebijakan disahkan direksi, dikomunikasikan, dan ditinjau berkala.');
        $tambah($iso, 'A.5.9', 'Inventaris informasi dan aset terkait', 'Organisasi', K::Sebagian, $u['admin']);
        $tambah($iso, 'A.5.15', 'Kontrol akses', 'Organisasi', K::Sebagian, $u['dewi']);
        $tambah($iso, 'A.5.24', 'Perencanaan dan persiapan penanganan insiden', 'Organisasi', K::Belum, $u['admin']);
        $tambah($iso, 'A.6.3', 'Kesadaran, pendidikan, dan pelatihan keamanan informasi', 'Orang', K::Sebagian, $u['sari']);
        $tambah($iso, 'A.7.2', 'Kontrol masuk fisik', 'Fisik', K::Patuh, $u['admin']);
        $tambah($iso, 'A.8.2', 'Hak akses istimewa', 'Teknologi', K::Belum, $u['dewi']);
        $tambah($iso, 'A.8.5', 'Autentikasi yang aman', 'Teknologi', K::Sebagian, $u['agus']);
        $tambah($iso, 'A.8.8', 'Pengelolaan kerentanan teknis', 'Teknologi', K::Sebagian, $u['dewi']);
        $tambah($iso, 'A.8.13', 'Cadangan informasi', 'Teknologi', K::Patuh, $u['dewi']);
        $tambah($iso, 'A.8.15', 'Logging', 'Teknologi', K::Belum, $u['dewi'], 'Log aplikasi dan server disimpan terpusat, dilindungi dari perubahan, dan ditinjau.');
        $tambah($iso, 'A.8.24', 'Penggunaan kriptografi', 'Teknologi', K::Patuh, $u['agus']);
        $tambah($iso, 'A.8.25', 'Siklus pengembangan yang aman', 'Teknologi', K::Belum, $u['agus']);
        $tambah($iso, 'A.8.28', 'Pemrograman yang aman (secure coding)', 'Teknologi', K::Belum, $u['agus']);
        $tambah($iso, 'A.8.32', 'Manajemen perubahan', 'Teknologi', K::Sebagian, $u['dewi']);

        $tambah($pdp, 'PDP-01', 'Dasar pemrosesan data pribadi tercatat', 'Perlindungan data', K::Sebagian, $u['sari'], 'Setiap pemrosesan punya dasar yang sah, misalnya persetujuan subjek data (Pasal 20).');
        $tambah($pdp, 'PDP-02', 'Notifikasi kegagalan pelindungan data paling lambat 3 x 24 jam', 'Perlindungan data', K::Belum, $u['admin'], 'Pemberitahuan tertulis ke subjek data dan lembaga bila terjadi kebocoran (Pasal 46).');
        $tambah($pdp, 'PDP-03', 'Penunjukan pejabat pelindungan data pribadi', 'Perlindungan data', K::Belum, $u['admin'], 'Pasal 53.');
        $tambah($pdp, 'PDP-04', 'Penilaian dampak pelindungan data pribadi', 'Perlindungan data', K::Belum, $u['sari'], 'Wajib untuk pemrosesan berisiko tinggi (Pasal 34).');
        $tambah($pdp, 'PDP-05', 'Pengamanan teknis data pribadi', 'Perlindungan data', K::Sebagian, $u['agus'], 'Enkripsi, pembatasan akses, dan pencatatan akses ke data pribadi.');

        $tambah($dev, 'DEV-01', 'Setiap perubahan kode lewat pull request dengan minimal satu reviewer', 'Teknologi', K::Sebagian, $u['agus']);
        $tambah($dev, 'DEV-02', 'Tidak ada password, token, atau API key di repositori', 'Teknologi', K::Belum, $u['agus'], 'Secret disimpan di .env (tidak di-commit) atau secret manager. Secret yang terlanjur bocor wajib diganti.');
        $tambah($dev, 'DEV-03', 'Secret scanning otomatis di pipeline', 'Teknologi', K::Belum, $u['dewi']);
        $tambah($dev, 'DEV-04', 'SAST dan SCA wajib lulus sebelum merge ke main', 'Teknologi', K::Belum, $u['dewi']);
        $tambah($dev, 'DEV-05', 'Image container dipindai dan tidak berjalan sebagai root', 'Teknologi', K::Belum, $u['dewi']);
        $tambah($dev, 'DEV-06', 'Log aplikasi dikirim ke SIEM dan memicu alert', 'Teknologi', K::Belum, $u['dewi']);

        // ---------------------------------------------------------------- Bukti
        foreach ([
            ['A.5.1', 'Dokumen Kebijakan Keamanan Informasi v3.0 yang disahkan direksi', 'admin', 95],
            ['A.7.2', 'Rekap log kartu akses ruang server bulan November', 'admin', 12],
            ['A.8.13', 'Laporan uji pemulihan backup kuartal III', 'dewi', 40],
            ['A.8.24', 'Hasil pengecekan konfigurasi TLS 1.3 dan enkripsi database', 'agus', 30],
            ['A.6.3', 'Daftar hadir pelatihan anti-phishing Oktober', 'sari', 55],
            ['DEV-01', 'Screenshot aturan branch protection repositori portal', 'agus', 8],
        ] as [$kode, $judul, $oleh, $hari]) {
            Bukti::create([
                'kontrol_id' => $kontrol[$kode]->id,
                'judul' => $judul,
                'tanggal' => now()->subDays($hari),
                'diunggah_oleh_id' => $u[$oleh]->id,
            ]);
        }

        // ---------------------------------------------------------------- Aset
        $aset = [];
        foreach ([
            ['portal', 'Portal Kepatuhan (aplikasi ini)', JenisAset::Aplikasi, Klasifikasi::Internal, false, 'VPS Jakarta', 'agus'],
            ['hris', 'Aplikasi HRIS', JenisAset::Aplikasi, Klasifikasi::Rahasia, true, 'Server internal Semarang', 'sari'],
            ['dbpel', 'Database pelanggan (PostgreSQL)', JenisAset::Database, Klasifikasi::SangatRahasia, true, 'Server internal Semarang', 'dewi'],
            ['web', 'Server web produksi (Ubuntu 22.04)', JenisAset::Server, Klasifikasi::Internal, false, 'VPS Jakarta', 'dewi'],
            ['repo', 'Organisasi GitHub perusahaan', JenisAset::LayananCloud, Klasifikasi::Rahasia, false, 'github.com', 'agus'],
            ['laptop', 'Laptop tim pengembang', JenisAset::Perangkat, Klasifikasi::Internal, false, 'Kantor Semarang', 'dewi'],
            ['backup', 'Bucket backup harian', JenisAset::LayananCloud, Klasifikasi::SangatRahasia, true, 'Object storage cloud', 'dewi'],
            ['siem', 'Server Wazuh (SIEM)', JenisAset::Server, Klasifikasi::Rahasia, false, 'VPS Jakarta', 'admin'],
        ] as [$kunci, $nama, $jenis, $klas, $pdpFlag, $lokasi, $pemilik]) {
            $aset[$kunci] = Aset::create([
                'nama' => $nama,
                'jenis' => $jenis,
                'klasifikasi' => $klas,
                'data_pribadi' => $pdpFlag,
                'lokasi' => $lokasi,
                'pemilik_id' => $u[$pemilik]->id,
            ]);
        }

        // ---------------------------------------------------------------- Temuan
        foreach ([
            ['Password database produksi ada di riwayat commit repositori', R::Kritis, S::Terbuka, Src::ScanOtomatis, 'repo', 'DEV-02', 'agus', -3,
                'File .env sempat ter-commit lalu dihapus di commit berikutnya. Password masih bisa dilihat lewat git log.'],
            ['SQL injection pada fitur ekspor laporan HRIS', R::Kritis, S::DalamPerbaikan, Src::Pentest, 'hris', 'A.8.28', 'agus', 4,
                'Parameter pencarian langsung digabung ke query SQL.'],
            ['Login admin HRIS belum memakai autentikasi dua faktor', R::Tinggi, S::Terbuka, Src::AuditInternal, 'hris', 'A.8.5', 'agus', 21, null],
            ['Library JavaScript usang dengan kerentanan XSS di HRIS', R::Tinggi, S::DalamPerbaikan, Src::ScanOtomatis, 'hris', 'A.8.8', 'agus', 12, null],
            ['Belum ada prosedur notifikasi kebocoran data 3 x 24 jam', R::Tinggi, S::Terbuka, Src::AuditInternal, null, 'PDP-02', 'admin', -6, null],
            ['Log akses server web belum dikirim ke SIEM', R::Sedang, S::Terbuka, Src::AuditInternal, 'web', 'A.8.15', 'dewi', 60, null],
            ['Container aplikasi berjalan sebagai user root', R::Sedang, S::Terbuka, Src::ScanOtomatis, 'portal', 'DEV-05', 'dewi', 75, null],
            ['Laptop pengembang belum memakai enkripsi disk', R::Sedang, S::DalamPerbaikan, Src::AuditInternal, 'laptop', 'A.8.24', 'dewi', 30, null],
            ['Header HTTP menampilkan versi framework', R::Rendah, S::Diterima, Src::Pentest, 'portal', 'A.8.8', 'agus', 150, null],
            ['Bucket backup bisa dibaca publik', R::Kritis, S::Selesai, Src::Pentest, 'backup', 'A.5.15', 'dewi', -20, null],
            ['Mantan karyawan masih punya akses ke GitHub perusahaan', R::Tinggi, S::Selesai, Src::LaporanStaf, 'repo', 'A.8.2', 'dewi', -10, null],
        ] as [$judul, $tingkat, $status, $sumber, $asetKey, $kontrolKode, $pj, $hariTenggat, $desk]) {
            Temuan::create([
                'judul' => $judul,
                'deskripsi' => $desk,
                'tingkat' => $tingkat,
                'status' => $status,
                'sumber' => $sumber,
                'aset_id' => $asetKey ? $aset[$asetKey]->id : null,
                'kontrol_id' => $kontrol[$kontrolKode]->id,
                'penanggung_jawab_id' => $u[$pj]->id,
                'tenggat' => now()->addDays($hariTenggat),
            ]);
        }
    }
}
