<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMKN 1 Denpasar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f7fa;
        }
    </style>
</head>

<body class="flex min-h-screen">

    <aside class="w-64 bg-[#001f3f] text-white flex flex-col fixed h-full transition-all">
        <div class="p-6">
            <h1 class="font-bold text-lg leading-tight">Admin Dashboard</h1>
            <p class="text-[10px] text-blue-300 font-bold uppercase tracking-wider mt-1">SMK Negeri 1 Denpasar</p>
        </div>

        <nav class="mt-6 flex-grow">
            <nav class="mt-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-6 py-4 bg-white/10 border-l-4 border-white font-bold text-sm text-white transition-all">
                    Permintaan Tertunda
                </a>

                <a href="{{ route('admin.dipinjam') }}"
                    class="flex items-center px-6 py-4 hover:bg-white/5 font-medium text-sm text-gray-300 hover:text-white transition-all">
                    Sedang Dipinjam
                </a>
            </nav>
        </nav>

        <div class="p-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf <button type="submit"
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
    </aside>

    <main class="flex-grow ml-64">
        <header class="bg-white border-b border-gray-100 p-4 flex justify-between items-center sticky top-0 z-10">
            <span class="font-bold text-[#001f3f] text-sm uppercase tracking-widest">SMK Negeri 1 Denpasar</span>
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=Admin&background=001f3f&color=fff"
                    class="w-8 h-8 rounded-full border border-gray-100">
            </div>
        </header>

        <div class="p-10">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-extrabold text-[#001f3f]">Menunggu Persetujuan</h2>
                    <p class="text-gray-400 mt-1 text-sm">Tinjau dan kelola permintaan reservasi peralatan terbaru.</p>
                </div>
                <div
                    class="bg-blue-100 text-[#001f3f] px-4 py-1.5 rounded-full text-[10px] font-bold flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#001f3f] rounded-full animate-pulse"></span>
                    {{ $pesanans->count() }} Permintaan
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                @foreach($pesanans as $p)
                    <div
                        class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full">
                        <div class="p-8 flex-grow">
                            <h3 class="text-xl font-bold text-[#001f3f] mb-1">
                                {{ $p->details->first()->barang->nama_barang ?? 'Barang' }}
                            </h3>

                            <p class="text-[11px] text-gray-400 font-bold uppercase mb-6">
                                Dipesan oleh: <span
                                    class="text-[#001f3f]">{{ $p->user->email ?? 'Email tidak ditemukan' }}</span>
                            </p>

                            <div class="space-y-3 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Tgl Pinjam:</span>
                                    <span class="text-[#001f3f] font-bold">{{ $p->tgl_pinjam }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Jam Pinjam:</span>
                                    <span class="text-[#001f3f] font-bold">{{ $p->jam_pinjam }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Tgl Kembali:</span>
                                    <span class="text-[#001f3f] font-bold">{{ $p->tgl_kembali }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Jam Kembali:</span>
                                    <span class="text-[#001f3f] font-bold">{{ $p->jam_kembali }}</span>
                                </div>
                                <div class="pt-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase block mb-1">Alasan:</span>
                                    <p class="text-gray-600 font-semibold italic">"{{ $p->keperluan }}"</p>
                                </div>
                            </div>
                        </div>

                        <div id="btn-group-{{ $p->id }}" class="p-6 bg-gray-50/50 border-t border-gray-50 flex gap-3">
                            <form action="{{ route('admin.approve', $p->id) }}" method="POST" class="flex-grow">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-[#001f3f] text-white py-3 rounded-lg font-bold text-xs uppercase tracking-widest">
                                    Terima
                                </button>
                            </form>

                            <button type="button" onclick="toggleReject('{{ $p->id }}')"
                                class="flex-grow bg-white border border-gray-200 text-gray-400 py-3 rounded-lg font-bold text-xs uppercase tracking-widest">
                                Tolak
                            </button>
                        </div>

                        <div id="reject-{{ $p->id }}" class="hidden p-6 bg-white border-t border-gray-50">
                            <form action="{{ route('admin.reject', $p->id) }}" method="POST">
                                @csrf
                                <textarea name="alasan" required placeholder="Berikan alasan penolakan..."
                                    class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl text-xs mb-3 focus:outline-none focus:ring-1 focus:ring-red-500"></textarea>
                                <div class="flex gap-2">
                                    <button type="submit"
                                        class="flex-grow bg-red-600 text-white py-2 rounded-lg font-bold text-[10px] uppercase">Konfirmasi
                                        Tolak</button>
                                    <button type="button" onclick="toggleReject('{{ $p->id }}')"
                                        class="px-4 py-2 border border-gray-200 text-gray-400 rounded-lg text-[10px] uppercase font-bold">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <script>
        function showRejectInput(id) {
            const box = document.getElementById(`reject-box-${id}`);
            const buttons = document.getElementById(`action-buttons-${id}`);

            // Toggle tampilan box alasan dan sembunyikan tombol utama
            box.classList.toggle('hidden');
            buttons.classList.toggle('hidden');
        }

        function approveRequest(id) {
            // Logika AJAX untuk approve bisa ditaruh di sini
            alert('Permintaan disetujui!');
        }

        function toggleReject(id) {
            const btnGroup = document.getElementById('btn-group-' + id);
            const rejectBox = document.getElementById('reject-' + id);

            // Fungsi toggle untuk menyembunyikan/menampilkan form
            btnGroup.classList.toggle('hidden');
            rejectBox.classList.toggle('hidden');
        }
    </script>
</body>

</html>