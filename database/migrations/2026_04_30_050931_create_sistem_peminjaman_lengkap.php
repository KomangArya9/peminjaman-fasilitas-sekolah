<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengguna', function ($table) {
    $table->id();
    $table->string('nama', 255);
    $table->string('email', 255)->unique();
    $table->string('kata_sandi', 255);
    $table->enum('peran', ['admin', 'user']);
    $table->timestamp('dibuat_pada')->useCurrent();
});

Schema::create('kategori', function ($table) {
    $table->id();
    $table->string('nama_kategori', 100);
    $table->timestamp('dibuat_pada')->useCurrent();
});

Schema::create('barang', function ($table) {
    $table->id();
    $table->foreignId('kategori_id')->constrained('kategori');
    $table->string('nama_barang', 255);
    $table->string('foto', 255)->nullable();
    $table->integer('stok_total');
    $table->integer('stok_tersedia');
});

Schema::create('peminjaman', function ($table) {
    $table->id();
    $table->foreignId('pengguna_id')->constrained('pengguna');
    $table->date('tgl_pinjam');
    $table->date('tgl_kembali');
    $table->text('keperluan');
    $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'])->default('menunggu');
    $table->text('catatan_admin')->nullable();
    $table->timestamp('dibuat_pada')->useCurrent();
});

Schema::create('detail_peminjaman', function ($table) {
    $table->id();
    $table->foreignId('peminjaman_id')->constrained('peminjaman');
    $table->foreignId('barang_id')->constrained('barang');
    $table->integer('jumlah');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sistem_peminjaman_lengkap');
    }
};
