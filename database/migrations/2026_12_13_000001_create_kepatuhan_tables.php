<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('peran')->default('staf')->after('email');
            $table->string('jabatan')->nullable()->after('peran');
        });

        Schema::create('standar', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('versi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kontrol', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standar_id')->constrained('standar')->cascadeOnDelete();
            $table->string('kode');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('status')->default('belum');
            $table->foreignId('pemilik_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tenggat')->nullable();
            $table->date('terakhir_ditinjau')->nullable();
            $table->timestamps();
            $table->unique(['standar_id', 'kode']);
        });

        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenis');
            $table->string('klasifikasi')->default('internal');
            $table->boolean('data_pribadi')->default(false);
            $table->string('lokasi')->nullable();
            $table->foreignId('pemilik_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('temuan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tingkat')->default('sedang');
            $table->string('status')->default('terbuka');
            $table->string('sumber')->default('audit_internal');
            $table->foreignId('aset_id')->nullable()->constrained('aset')->nullOnDelete();
            $table->foreignId('kontrol_id')->nullable()->constrained('kontrol')->nullOnDelete();
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tenggat')->nullable();
            $table->timestamp('diselesaikan_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('bukti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kontrol_id')->constrained('kontrol')->cascadeOnDelete();
            $table->string('judul');
            $table->string('berkas')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal');
            $table->foreignId('diunggah_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti');
        Schema::dropIfExists('temuan');
        Schema::dropIfExists('aset');
        Schema::dropIfExists('kontrol');
        Schema::dropIfExists('standar');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['peran', 'jabatan']));
    }
};
