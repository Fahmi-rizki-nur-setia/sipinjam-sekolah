<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_pinjam');
            $table->date('estimasi_kembali');
            $table->date('tanggal_selesai')->nullable();
            $table->text('tujuan_peminjaman');
            $table->enum('status', [
                'draft', 'menunggu_persetujuan', 'disetujui', 'ditolak',
                'siap_diambil', 'sedang_dipinjam', 'selesai', 'dibatalkan'
            ])->default('menunggu_persetujuan');
            $table->text('catatan_peminjam')->nullable();
            $table->timestamps();
            $table->index(['status', 'tanggal_pinjam']);
        });

        Schema::create('borrowing_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('jumlah_diminta');
            $table->unsignedInteger('jumlah_disetujui')->default(0);
            $table->unsignedInteger('jumlah_diserahkan')->default(0);
            $table->unsignedInteger('jumlah_dikembalikan')->default(0);
            $table->timestamps();
        });

        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->enum('keputusan', ['disetujui', 'ditolak']);
            $table->text('alasan_catatan')->nullable();
            $table->timestamp('waktu_keputusan');
            $table->timestamps();
        });

        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->string('penerima_aktual');
            $table->timestamp('waktu_penyerahan');
            $table->text('catatan_kondisi_awal')->nullable();
            $table->timestamps();
        });

        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengembalian', 30)->unique();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_kembali_aktual');
            $table->boolean('is_terlambat')->default(false);
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->string('foto_bukti')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
        });

        Schema::create('return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_id')->constrained('returns')->cascadeOnDelete();
            $table->foreignId('borrowing_detail_id')->constrained('borrowing_details')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('jumlah_baik')->default(0);
            $table->unsignedInteger('jumlah_rusak_ringan')->default(0);
            $table->unsignedInteger('jumlah_rusak_berat')->default(0);
            $table->unsignedInteger('jumlah_hilang')->default(0);
            $table->text('keterangan_kondisi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_details');
        Schema::dropIfExists('returns');
        Schema::dropIfExists('handovers');
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('borrowing_details');
        Schema::dropIfExists('borrowings');
    }
};
