<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // WAJIB TAMBAHKAN INI UNTUK PENGHITUNGAN TANGGAL

class PeminjamanController extends Controller
{
    public function index()
    {
        $pesanans = Peminjaman::with('details.barang')
                    ->where('pengguna_id', Auth::id())
                    ->orderBy('id', 'desc')
                    ->get();

        return view('pesanan', compact('pesanans'));
    }

    public function tambahKeranjang($id)
    {
        $barang = Barang::findOrFail($id);
        $keranjang = session()->get('keranjang', []);

        // Logika: Hanya bisa 1 barang (sesuai permintaan di Blade)
        if(count($keranjang) >= 1) {
            return redirect()->back()->with('error', 'Hanya bisa meminjam 1 barang!');
        }

        $keranjang[$id] = [
            "id" => $barang->id,
            "nama" => $barang->nama_barang,
            "foto" => $barang->foto
        ];

        session()->put('keranjang', $keranjang);
        return redirect()->back()->with('success', 'Barang ditambahkan ke keranjang!');
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang', []);
        if(isset($keranjang[$id])) {
            unset($keranjang[$id]);
            session()->put('keranjang', $keranjang);
        }
        return redirect()->back()->with('success', 'Barang dihapus!');
    }

    public function checkout(Request $request)
    {
        // ================= VALIDASI PEMBATASAN HARI =================
        $keranjang = session()->get('keranjang', []);

        // Hitung durasi hari menggunakan Carbon
        $tglPinjam = Carbon::parse($request->tgl_pinjam);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $durasiHari = $tglPinjam->diffInDays($tglKembali);

        foreach ($keranjang as $item) {
            // Cari data barang di database untuk mengecek kategorinya
            $barang = Barang::find($item['id']);
            
            if ($barang) {
                // Kategori 2 = Elektronik, Kategori 3 = Olahraga
                if (in_array($barang->kategori_id, [2, 3])) {
                    
                    // Jika meminjam lebih dari 1 hari (misal pinjam tgl 1, balik tgl 3), blokir!
                    if ($durasiHari > 1) {
                        return redirect()->back()
                            ->withInput()
                            ->with('error', 'Gagal! Untuk peralatan Elektronik dan Olahraga, batas waktu peminjaman maksimal adalah 1 hari.');
                    }
                }
            }
        }
        // ============================================================

        // Simpan Peminjaman (Hanya dieksekusi jika lolos validasi di atas)
        $pinjam = Peminjaman::create([
            'pengguna_id' => Auth::id(),
            'tgl_pinjam'  => $request->tgl_pinjam,
            'jam_pinjam'  => $request->jam_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'jam_kembali' => $request->jam_kembali,
            'keperluan'   => $request->keperluan,
            'status'      => 'menunggu'
        ]);

        // Simpan Detail
        foreach ($keranjang as $item) {
            DetailPeminjaman::create([
                'peminjaman_id' => $pinjam->id,
                'barang_id'     => $item['id'],
                'jumlah'        => 1
            ]);
        }

        session()->forget('keranjang');
        return redirect('/pesanan')->with('success', 'Berhasil mengirim permohonan!');
    }
}