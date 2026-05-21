<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - SMKN 1 Denpasar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
        }

        .sidebar-transition {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="text-gray-800">

    <nav class="fixed top-0 left-0 right-0 z-[100] bg-[#001f3f]/85 backdrop-blur-md border-b border-white/10 shadow-lg">
        <div class="flex justify-between items-center p-4 max-w-7xl mx-auto">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo-smk-1.jpg') }}" class="w-10 h-10 object-contain rounded-lg">
                <span class="font-bold text-sm tracking-widest text-white uppercase leading-none">
                    SMK Negeri 1 Denpasar
                </span>
            </div>

            <button onclick="toggleSidebar()"
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 7h16" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 12h16" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 17h16" />
                </svg>
            </button>
        </div>
    </nav>

    <main class="pt-32 pb-20 px-6 max-w-6xl mx-auto min-h-screen">
        <div class="mb-10 text-center md:text-left">
            <h2 class="text-3xl font-bold text-[#001f3f]">Pesanan Saya</h2>
            <p class="text-gray-400 mt-2 text-sm uppercase tracking-widest font-semibold italic">Riwayat Peminjaman
                Barang</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($pesanans as $p)
                    <div
                        class="bg-white rounded-[32px] shadow-sm border border-gray-100 overflow-hidden transition-all hover:shadow-md">
                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-xl shadow-sm">
                                        📦</div>
                                    <div>
                                        <h3 class="text-xl font-bold text-[#001f3f]">
                                            {{ $p->details->first()->barang->nama_barang ?? 'Barang' }}
                                        </h3>
                                        <p class="text-[11px] text-gray-400 font-bold uppercase mt-1">
                                            {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="px-4 py-1.5 rounded-full text-[10px] font-bold uppercase
                                                                                                                {{ $p->status == 'disetujui' || $p->status == 'Approved' ? 'bg-green-100 text-green-600' :
                ($p->status == 'ditolak' || $p->status == 'Rejected' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600') }}">
                                    {{ $p->status }}
                                </span>
                            </div>

                            <div class="mb-6">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">Alasan / Tujuan:</p>
                                <div
                                    class="bg-gray-50 rounded-2xl p-5 text-sm text-gray-600 italic border border-gray-50 min-h-[100px]">
                                    "{{ $p->keperluan }}"
                                </div>
                            </div>

                            <div class="flex gap-4 text-[10px] text-gray-400 font-bold uppercase">
                                <span class="bg-white px-3 py-1 rounded-lg border border-gray-100">🕒 {{ $p->jam_pinjam }} -
                                    {{ $p->jam_kembali }}</span>
                                <span class="bg-white px-3 py-1 rounded-lg border border-gray-100">📅 Kembali:
                                    {{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="bg-[#001f3f] p-4 text-right">
                            <button onclick="openModal({
                                    nama: '{{ auth()->user()->email }}', 
                                    item: '{{ $p->details->first()->barang->nama_barang ?? 'Barang' }}',
                                    status: '{{ $p->status }}',
                                    tglStart: '{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}',
                                    tglEnd: '{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}',
                                    jamStart: '{{ $p->jam_pinjam }}',
                                    jamEnd: '{{ $p->jam_kembali }}'
                                })"
                                class="text-white text-[11px] font-bold uppercase tracking-widest hover:underline transition">
                                Detail Pesanan →
                            </button>
                        </div>
                    </div>
            @empty
                <div
                    class="col-span-full py-20 text-center bg-white rounded-[40px] border-2 border-dashed border-gray-100 text-gray-400 font-medium italic">
                    Belum ada data pesanan.
                </div>
            @endforelse
        </div>
    </main>

    <div id="sidebar"
        class="sidebar-transition fixed inset-y-0 right-0 w-80 bg-[#f4f5f9] shadow-2xl z-[150] transform translate-x-full">
        <div class="p-8 h-full flex flex-col">
            <div class="flex justify-between items-start mb-8">
                <div class="flex flex-col">
                    <h2 class="font-bold text-[#1e3a8a] text-lg leading-tight">SMK Negeri 1 Denpasar</h2>
                    <p class="text-xs text-gray-400 mt-1">Peminjaman barang</p>
                </div>
                <button onclick="toggleSidebar()"
                    class="text-gray-300 hover:text-red-500 text-2xl transition">✕</button>
            </div>

            <nav class="flex-grow">
                <ul class="space-y-4">
                    <li>
                        <a href="/dashboard"
                            class="flex items-center gap-4 text-gray-500 p-4 rounded-xl text-sm hover:bg-white transition">
                            <span class="w-4 h-4 rounded-full border-2 border-gray-300"></span> Home
                        </a>
                    </li>
                    <li>
                        <a href="/pesanan"
                            class="flex items-center gap-4 bg-blue-100 text-[#1e3a8a] p-4 rounded-xl font-bold text-sm">
                            <span class="w-4 h-4 rounded-full bg-[#1e3a8a]"></span> Pesanan
                        </a>
                    </li>
                </ul>
            </nav>

            <form action="/logout" method="POST" class="mt-auto">
                @csrf
                <button type="submit"
                    class="w-full bg-[#c21807] text-white py-4 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-red-700 transition shadow-lg shadow-red-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div id="modalReceipt" class="fixed inset-0 z-[200] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-[#001f3f]/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <div
            class="relative bg-white w-full max-w-[400px] rounded-[32px] shadow-2xl overflow-hidden transform transition-all">
            <div class="p-8">
                <div class="flex flex-col items-center text-center mb-8">
                    <img src="{{ asset('img/logo-smk-1.jpg') }}" class="w-16 h-16 object-contain mb-4">
                    <h3 class="font-bold text-[#001f3f] text-lg leading-tight uppercase">SMK Negeri 1 Denpasar</h3>
                    <p class="text-xs text-gray-400 font-medium italic mt-1 font-bold">Bukti Peminjaman</p>
                </div>

                <div class="relative border-t-2 border-dashed border-gray-100 my-6">
                    <div
                        class="absolute -top-3 left-1/2 -translate-x-1/2 w-6 h-6 bg-white rounded-full border border-gray-100 flex items-center justify-center">
                        <div class="w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Nama Pemesan</p>
                            <p id="receiptName" class="font-bold text-[#001f3f] mt-1 text-sm"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Status</p>
                            <span id="receiptStatus"
                                class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase mt-1">
                                Menunggu
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Nama Item</p>
                        <p id="receiptItem" class="font-bold text-[#001f3f] mt-1 text-lg">Ruang Podcast</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-4">
                        <div>
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Tanggal Pemesan</p>
                            <p id="receiptDateStart" class="text-xs font-bold text-[#001f3f] mt-1 italic">07 May 2026
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest text-right">Tanggal
                                Kembali</p>
                            <p id="receiptDateEnd" class="text-xs font-bold text-[#001f3f] mt-1 text-right italic">08
                                May 2026</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Jam Pemesan</p>
                            <p id="receiptTimeStart" class="text-xs font-bold text-[#001f3f] mt-1 italic">23:38:00</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest text-right">Jam
                                Kembali</p>
                            <p id="receiptTimeEnd" class="text-xs font-bold text-[#001f3f] mt-1 text-right italic">
                                23:42:00</p>
                        </div>
                    </div>
                </div>

                <button type="button" onclick="closeModal()"
                    class="w-full mt-10 bg-[#c21807] text-white py-4 rounded-2xl font-bold hover:bg-red-700 transition shadow-lg shadow-red-900/20 uppercase tracking-widest text-xs relative z-[210]">
                    TUTUP
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('translate-x-full');
        }

        function openModal(data) {
            // Isi Nama Pemesan dengan email login yang dikirim dari tombol
            document.getElementById('receiptName').innerText = data.nama;

            // Isi data lainnya
            document.getElementById('receiptItem').innerText = data.item;
            document.getElementById('receiptDateStart').innerText = data.tglStart;
            document.getElementById('receiptDateEnd').innerText = data.tglEnd;
            document.getElementById('receiptTimeStart').innerText = data.jamStart;
            document.getElementById('receiptTimeEnd').innerText = data.jamEnd;

            // Logika Status & Warna (Menunggu = Kuning/Amber)
            const statusEl = document.getElementById('receiptStatus');
            statusEl.innerText = data.status;
            statusEl.className = "inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase mt-1";

            const s = data.status.toLowerCase();
            if (s === 'menunggu' || s === 'pending') {
                statusEl.classList.add('bg-amber-100', 'text-amber-600');
            } else if (s === 'disetujui' || s === 'approved') {
                statusEl.classList.add('bg-green-100', 'text-green-600');
            } else {
                statusEl.classList.add('bg-red-100', 'text-red-600');
            }

            // Munculkan Modal
            document.getElementById('modalReceipt').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('modalReceipt');
            if (modal) {
                modal.classList.add('hidden'); // Sembunyikan modal
                document.body.style.overflow = 'auto'; // Kembalikan scrollbar body
                console.log("Modal ditutup!"); // Cek di console (F12) jika ini muncul
            }
        }
    </script>
</body>

</html>