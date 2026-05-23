<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

// ==========================================
//          --- LOGIN & LOGOUT ---
// ==========================================
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/proses-login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
//      --- KHUSUS USER (SISWA) ---
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Dashboard Siswa
    Route::get('/dashboard', function () {
        $barangs = Barang::all();
        return view('dashboard', compact('barangs'));
    })->name('dashboard');

    // Keranjang (Tambah & Hapus Item)
    Route::get('/tambah-keranjang/{id}', [PeminjamanController::class, 'tambahKeranjang']);
    Route::get('/hapus-keranjang/{id}', [PeminjamanController::class, 'hapusKeranjang']);

    // Checkout (Sekarang Bertindak Sebagai Endpoint API JSON)
    Route::post('/checkout', [PeminjamanController::class, 'checkout'])->name('checkout');

    // Halaman Riwayat Pesanan Siswa
    Route::get('/pesanan', [PeminjamanController::class, 'index'])->name('pesanan.index');
});


// ==========================================
//         --- KHUSUS ADMIN ---
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Gunakan pengecekan manual di dalam route jika middleware 'admin' belum dibuat
    Route::get('/admin/dashboard', function () {
        if (Auth::user()->peran !== 'admin') {
            return redirect('/dashboard'); // Jika bukan admin, lempar ke dashboard siswa
        }
        return app(App\Http\Controllers\AdminController::class)->index();
    })->name('admin.dashboard');

    // Route aksi Approve & Reject
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
    Route::post('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');

    // Rute untuk melihat halaman daftar barang yang sedang dipinjam
    Route::get('/admin/sedang-dipinjam', [AdminController::class, 'sedangDipinjam'])->name('admin.dipinjam');

    // Rute aksi untuk memproses pengembalian barang
    Route::post('/admin/kembalikan/{id}', [AdminController::class, 'kembalikan'])->name('admin.kembalikan');

    Route::post('/checkout', [PeminjamanController::class, 'checkout']);
});

Route::post('/api-test/checkout', [PeminjamanController::class, 'checkout']);