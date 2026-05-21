<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null; 

    protected $fillable = [
        'pengguna_id', 'tgl_pinjam', 'jam_pinjam', 
        'tgl_kembali', 'jam_kembali', 'keperluan', 'status', 'catatan_admin'
    ];

    // Hubungan ke User (menggunakan pengguna_id sesuai modelmu)
    public function user()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function details()
    {
        return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id');
    }
}