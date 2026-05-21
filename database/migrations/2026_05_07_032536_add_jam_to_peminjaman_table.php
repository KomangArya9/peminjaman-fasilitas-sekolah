<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Menambahkan kolom jam_pinjam setelah tgl_pinjam
            $table->time('jam_pinjam')->after('tgl_pinjam')->nullable();
            // Menambahkan kolom jam_kembali setelah tgl_kembali
            $table->time('jam_kembali')->after('tgl_kembali')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn(['jam_pinjam', 'jam_kembali']);
        });
    }
};