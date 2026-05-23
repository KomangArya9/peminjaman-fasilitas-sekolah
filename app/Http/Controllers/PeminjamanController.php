<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // WAJIB UNTUK PENGHITUNGAN DURASI HARI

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

        // Logika: Hanya bisa 1 barang di dalam keranjang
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

    /**
     * =========================================================================
     * JALUR checkout LAMA SUDAH DIUBAH TOTAL MENJADI SISTEM RESPONS API (JSON)
     * =========================================================================
     * Langkah ini memastikan tidak ada bentrokan rute antara sistem lama dan baru.
     */
    public function checkout(Request $request)
    {
        // 1. Ambil data keranjang dari session
        $keranjang = session()->get('keranjang', []);

        // Jika keranjang kosong, kembalikan respons error berformat JSON
        if (empty($keranjang)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal! Keranjang peminjaman Anda masih kosong.'
            ], 400);
        }

        // 2. Hitung durasi hari menggunakan library Carbon
        $tglPinjam = Carbon::parse($request->tgl_pinjam);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $durasiHari = $tglPinjam->diffInDays($tglKembali);

        // 3. Validasi Aturan Batas Waktu Kategori Barang
        foreach ($keranjang as $item) {
            $barang = Barang::find($item['id']);
            
            if ($barang) {
                // Kategori 2 = Elektronik, Kategori 3 = Olahraga
                if (in_array($barang->kategori_id, [2, 3])) {
                    if ($durasiHari > 1) {
                        // Jika melanggar aturan, kirim respons error JSON (Bukan redirect back!)
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Gagal! Untuk peralatan Elektronik dan Olahraga, batas waktu peminjaman maksimal adalah 1 hari.'
                        ], 400); 
                    }
                }
            }
        }

        // 4. Simpan ke Tabel Peminjaman jika lolos verifikasi validasi di atas
        $pinjam = Peminjaman::create([
            'pengguna_id' => Auth::id() ?: 1, // Jika session login kosong/testing, otomatis menggunakan ID pengguna 1
            'tgl_pinjam'  => $request->tgl_pinjam,
            'jam_pinjam'  => $request->jam_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'jam_kembali' => $request->jam_kembali,
            'keperluan'   => $request->keperluan,
            'status'      => 'menunggu'
        ]);

        // 5. Simpan ke Tabel Detail Peminjaman
        foreach ($keranjang as $item) {
            DetailPeminjaman::create([
                'peminjaman_id' => $pinjam->id,
                'barang_id'     => $item['id'],
                'jumlah'        => 1
            ]);
        }

        // 6. Bersihkan data keranjang dari session setelah transaksi berhasil
        session()->forget('keranjang');

        // 7. Kembalikan balasan sukses berbentuk JSON murni ke JavaScript Fetch
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengirim permohonan peminjaman via API!',
            'data' => $pinjam
        ], 201); 
    }

    /**
     * FUNGSI checkoutAPI BISA TETAP DIBIARKAN SEBAGAI ENDPOINT CADANGAN
     */
    public function checkoutAPI(Request $request)
    {
        return $this->checkout($request);
    }
}