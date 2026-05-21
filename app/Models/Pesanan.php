<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    // Nama tabel di database (pastikan sesuai, biasanya jamak: pesanans)
    protected $table = 'pesanans';

    // Kolom yang boleh diisi manual
    protected $fillable = [
        'user_id', 
        'tgl_pinjam', 
        'tgl_kembali', 
        'jam_pinjam', 
        'jam_kembali', 
        'keperluan', 
        'status', 
        'alasan_penolakan'
    ];

    // Hubungan: Satu pesanan dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hubungan: Satu pesanan punya banyak detail (barang yang dipinjam)
    public function details()
    {
        return $this->hasMany(PesananDetail::class); // Pastikan model detail juga ada nanti
    }
}