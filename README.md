# Portal Kepatuhan PT DevSecOps

Aplikasi internal PT DevSecOps (perusahaan fiktif) untuk memantau kepatuhan keamanan informasi.
Dipakai sebagai proyek contoh mata kuliah DevSecOps (RKS19S).

Isinya:

- **Standar & regulasi**: ISO/IEC 27001:2022 Lampiran A, UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi, dan kebijakan pengembangan aplikasi aman milik perusahaan.
- **Kontrol**: status penerapan tiap kontrol (belum, sebagian, patuh, tidak berlaku), pemilik, dan bukti penerapannya.
- **Bukti audit**: dokumen pendukung untuk tiap kontrol.
- **Aset TI**: aplikasi, server, database, dan layanan cloud, termasuk penanda aset yang menyimpan data pribadi.
- **Temuan**: hasil audit, pentest, atau scan otomatis. Tenggat perbaikan otomatis mengikuti tingkat risiko (kritis 7 hari, tinggi 30, sedang 90, rendah 180).
- **Dasbor**: tingkat kepatuhan, temuan aktif, temuan lewat tenggat, dan grafik.
- **Cetak laporan** temuan untuk rapat manajemen.

Dibangun dengan Laravel 13, Filament 5, dan SQLite.

## Kebutuhan

- PHP 8.3 atau lebih baru, dengan ekstensi `intl`, `zip`, `pdo_sqlite`
- Composer 2
- Git

## Menjalankan di laptop

```bash
git clone <url-repo-ini> portal-kepatuhan
cd portal-kepatuhan
composer install
cp .env.example .env          # di Windows CMD: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # jawab "yes" kalau ditanya membuat database.sqlite
php artisan serve
```

Buka http://localhost:8000. Halaman awal langsung diarahkan ke login.

## Akun demo

Semua akun memakai kata sandi `password`.

| Email | Peran |
|---|---|
| admin@ptdevsecops.test | Admin keamanan |
| auditor@ptdevsecops.test | Auditor |
| dewi@ptdevsecops.test | Staf (DevOps) |
| agus@ptdevsecops.test | Staf (Backend) |
| sari@ptdevsecops.test | Staf (HR) |

Hanya admin yang bisa mengelola pengguna.

## Menjalankan tes

```bash
php artisan test
```

## Menjalankan dengan Docker

```bash
docker build -t portal-kepatuhan .
docker run -p 8000:8000 portal-kepatuhan
```

## Struktur penting

```
app/Enums/                    status, tingkat risiko, jenis aset, peran
app/Models/                   Standar, Kontrol, Bukti, Aset, Temuan, User
app/Filament/Resources/       halaman admin per modul
app/Filament/Widgets/         widget dasbor
app/Http/Controllers/         laporan cetak
app/Services/                 notifikasi WhatsApp untuk temuan kritis
database/seeders/             data contoh
tests/Feature/                tes halaman dan aturan bisnis
```

Semua nama orang, email, dan kejadian di data contoh adalah fiktif.
