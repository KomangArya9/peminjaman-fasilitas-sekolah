<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang'; // Nama tabel database kamu

    // TAMBAHKAN BARIS INI UNTUK MEMATIKAN TIMESTAMPS OTOMATIS
    public $timestamps = false; 

    protected $fillable = [
        'kategori_id', 'nama_barang', 'foto', 'stok_total', 'stok_tersedia'
    ];
}