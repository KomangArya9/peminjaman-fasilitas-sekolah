<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class AdminController extends Controller
{
    public function index()
    {
        $pesanans = Peminjaman::with(['user', 'details.barang'])
            ->where('status', 'menunggu')
            ->get();

        return view('admin_dashboard', compact('pesanans'));
    }

    public function approve($id)
    {
        // 1. Update status peminjaman jadi disetujui
        Peminjaman::where('id', $id)->update(['status' => 'disetujui']);

        // 2. Ambil data barang langsung dari tabel detail menggunakan Query Builder (Bypass Model)
    
        $details = DB::table('detail_peminjaman')
            ->where('peminjaman_id', $id)
            ->get();

        // 3. Kurangi stok_tersedia langsung lewat loop ini
        foreach ($details as $detail) {
            Barang::where('id', $detail->barang_id)->decrement('stok_tersedia');
        }

        return redirect()->back()->with('success', 'Berhasil disetujui dan stok dipaksa berkurang!');
    }

    public function reject(Request $request, $id)
    {
        Peminjaman::where('id', $id)->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->alasan
        ]);
        return redirect()->back();
    }
    // 1. Fungsi untuk menampilkan halaman barang yang sedang dipinjam
    public function sedangDipinjam()
    {
        // Mengambil data peminjaman yang statusnya 'disetujui' (artinya sedang dibawa siswa)
        $dipinjams = Peminjaman::with(['user', 'details.barang'])
            ->where('status', 'disetujui')
            ->get();

        return view('admin_dipinjam', compact('dipinjams'));
    }

    // 2. Fungsi untuk memproses pengembalian barang dan memulihkan stok
    public function kembalikan($id)
    {
        // Ubah status peminjaman dari 'disetujui' menjadi 'dikembalikan'
        Peminjaman::where('id', $id)->update(['status' => 'dikembalikan']);

        // Ambil detail barang dari peminjaman ini langsung via tabel detail_peminjaman
        $details = DB::table('detail_peminjaman')
            ->where('peminjaman_id', $id)
            ->get();

        // Kembalikan stok_tersedia di tabel barang (increment / ditambah kembali)
        foreach ($details as $detail) {
            \App\Models\Barang::where('id', $detail->barang_id)->increment('stok_tersedia');
        }

        return redirect()->back()->with('success', 'Barang berhasil dikembalikan dan stok tersedia telah bertambah!');
    }
}