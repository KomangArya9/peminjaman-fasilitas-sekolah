<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna'; // Sesuai gambar DB kamu

    protected $fillable = [
        'nama', 'email', 'kata_sandi', 'peran', 'dibuat_pada'
    ];

    // Beritahu Laravel kolom password-nya adalah 'kata_sandi'
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }
    
    // Matikan timestamps jika tidak ada kolom created_at/updated_at standar
    public $timestamps = false;
}