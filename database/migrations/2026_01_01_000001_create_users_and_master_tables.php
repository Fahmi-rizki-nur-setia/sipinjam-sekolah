<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('nomor_induk')->nullable()->unique();
            $table->enum('role', ['admin', 'petugas', 'guru', 'siswa', 'kepala_sekolah'])->default('siswa');
            $table->string('kelas_jabatan')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->index(['role', 'is_active']);
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kategori', 10)->unique();
            $table->string('nama_kategori');
            $table->string('icon')->default('box');
            $table->string('warna_badge', 20)->default('#237C9B');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_lokasi', 10)->unique();
            $table->string('nama_lokasi');
            $table->string('gedung_lantai')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_inventaris', 30)->unique();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->string('nama_barang');
            $table->string('merek')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('jumlah_total')->default(0);
            $table->unsignedInteger('jumlah_tersedia')->default(0);
            $table->unsignedInteger('jumlah_dipinjam')->default(0);
            $table->unsignedInteger('jumlah_rusak')->default(0);
            $table->unsignedInteger('jumlah_hilang')->default(0);
            $table->enum('kondisi_umum', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->boolean('boleh_dipinjam_siswa')->default(true);
            $table->date('tanggal_pengadaan')->nullable();
            $table->decimal('harga_pengadaan', 15, 2)->default(0);
            $table->string('sumber_pengadaan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['nama_barang', 'kode_inventaris']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('users');
    }
};
