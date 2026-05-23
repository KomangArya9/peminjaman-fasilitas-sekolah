<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Peminjaman Barang SMK Negeri 1 Denpasar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 31, 63, 0.75), rgba(0, 31, 63, 0.75)),
                url('https://tse1.mm.bing.net/th/id/OIP.9D-VLQdP-vlwDDfFitziywHaDt?pid=Api&P=0&h=180');
            background-size: cover;
            background-position: center;
        }

        .sidebar-transition {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Animasi Smooth untuk Notifikasi */
        @keyframes slideInUp {
            from { transform: translate(-50%, 100%); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }
        @keyframes slideOutDown {
            from { transform: translate(-50%, 0); opacity: 1; }
            to { transform: translate(-50%, 100%); opacity: 0; }
        }
        .animate-slide-in { animation: slideInUp 0.5s ease forwards; }
        .animate-slide-out { animation: slideOutDown 0.5s ease forwards; }
    </style>
</head>

<body class="bg-[#f8f9fc] text-gray-900">

    <div class="relative">

        <header id="hero" class="hero-section h-[500px] text-white">
            <nav class="fixed top-0 left-0 right-0 z-[100] bg-[#001f3f]/85 backdrop-blur-md border-b border-white/10 shadow-lg transition-all duration-300">
                <div class="flex justify-between items-center p-4 max-w-7xl mx-auto">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <img src="{{ asset('img/logo-smk-1.jpg') }}" class="w-10 h-10 object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-sm tracking-widest text-white uppercase leading-none">
                                SMK Negeri 1 Denpasar
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()"
                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all active:scale-90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </nav>

            <div class="h-[74px]"></div>

            <div class="flex flex-col items-center justify-center h-[350px] text-center px-4">
                <h1 class="text-3xl md:text-5xl font-bold mb-4 tracking-tight">Peminjaman Barang</h1>
                <h2 class="text-2xl md:text-4xl font-bold mb-6 italic opacity-90">SMK Negeri 1 Denpasar</h2>
                <p class="max-w-2xl text-[11px] md:text-sm text-gray-200 leading-relaxed font-light">
                    Sistem manajemen sumber daya institusi terpadu untuk mendukung efisiensi operasional dan kenyamanan belajar mengajar.
                </p>
            </div>
        </header>

        @if(session('success'))
            <div id="toast-notification" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[300] animate-slide-in">
                <div class="bg-[#001f3f] text-white px-8 py-4 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] flex items-center gap-3 border border-white/10">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-xs">✓</div>
                    <span class="font-bold text-sm tracking-wide">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div id="toast-warning" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[300] hidden">
            <div class="bg-amber-600 text-white px-8 py-4 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] flex items-center gap-3 border border-white/10">
                <div class="w-6 h-6 bg-white text-amber-600 rounded-full flex items-center justify-center text-xs font-bold">!</div>
                <span id="warning-message" class="font-bold text-sm tracking-wide">Hanya bisa meminjam 1 item!</span>
            </div>
        </div>

        <section id="panduan" class="py-20 px-6 scroll-mt-10">
            <div class="max-w-4xl mx-auto">
                <h3 class="text-3xl font-bold text-center mb-12 text-[#001f3f]">Panduan Peminjaman</h3>
                <div class="bg-white rounded-[24px] shadow-sm p-8 md:p-14 border border-gray-100">
                    <div class="space-y-6 text-sm text-gray-600 leading-relaxed">
                        <div class="flex gap-4">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">1</span>
                            <p>Pilih barang atau ruangan yang tersedia pada katalog di bawah ini dengan menekan tombol <span class="font-bold text-[#001f3f]">+</span>.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">2</span>
                            <p>Buka keranjang peminjaman dan lengkapi detail formulir seperti tanggal, waktu, and tujuan peminjaman secara jelas.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">3</span>
                            <p>Klik tombol <span class="font-bold text-[#001f3f]">Kirim Permohonan</span> dan tunggu konfirmasi admin melalui halaman Pesanan Saya.</p>
                        </div>

                        <hr class="border-gray-100 my-8">

                        <div class="bg-amber-50 border-l-4 border-amber-400 p-4 rounded-r-xl">
                            <div class="flex items-center gap-3">
                                <span class="text-amber-600 text-lg">⚠️</span>
                                <p class="text-amber-800 font-semibold italic text-[13px]">
                                    Penting: Anda hanya diperbolehkan meminjam 1 barang/ruangan dalam satu formulir pengajuan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="kategori" class="pb-32 px-6 max-w-7xl mx-auto scroll-mt-10">
            <h3 class="text-3xl font-bold text-center mb-16 text-[#001f3f] tracking-tighter uppercase">Kategori</h3>

            @foreach(['Ruangan', 'Elektronik', 'Alat Olahraga'] as $index => $kat)
                <div id="{{ Str::slug($kat) }}" class="mb-20 scroll-mt-28">
                    <h4 class="font-bold text-xl mb-8 text-[#001f3f] flex items-center gap-3">
                        <span class="text-blue-900 text-2xl">●</span> {{ $kat }}
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @forelse($barangs->where('kategori_id', $index + 1) as $b)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group hover:shadow-md transition-all">
                                <div class="h-48 bg-gray-100 relative overflow-hidden">
                                    <img src="{{ $b->foto ? asset('storage/' . $b->foto) : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=400' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <div class="absolute top-4 right-4">
                                        @if($b->stok_tersedia > 0)
                                            <span class="text-[10px] font-bold px-3 py-1 rounded bg-[#d1fae5] text-[#065f46] shadow-sm uppercase tracking-tighter">
                                                {{ $kat == 'Ruangan' ? 'Tersedia' : 'Stock: ' . $b->stok_tersedia }}
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold px-3 py-1 rounded bg-[#fee2e2] text-[#991b1b] shadow-sm uppercase tracking-tighter">Dipinjam</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-5 bg-[#001f3f] text-white flex justify-between items-center group-hover:bg-[#001226] transition-colors">
                                    <div class="max-w-[75%]">
                                        <h5 class="font-bold text-[14px] leading-tight truncate uppercase">{{ $b->nama_barang }}</h5>
                                        <p class="text-[10px] opacity-60 mt-1 font-light italic truncate">
                                            {{ $b->deskripsi ?? 'Fasilitas standar SMK Negeri 1 Denpasar.' }}
                                        </p>
                                    </div>
                                    @if($b->stok_tersedia > 0)
                                        <button onclick="handleAddToCart(event, '/tambah-keranjang/{{ $b->id }}')" class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center text-xl font-normal leading-none pb-1 hover:bg-white hover:text-[#001f3f] transition-all">+</button>
                                    @else
                                        <span class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center opacity-40 cursor-not-allowed">🚫</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 py-16 text-center border-2 border-dashed border-gray-200 rounded-2xl">
                                <p class="text-gray-400 italic text-sm">Belum ada data barang.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <div class="sticky bottom-10 flex justify-end px-10 pb-5 pointer-events-none z-[90]">
            <button onclick="toggleCartModal()"
                class="pointer-events-auto bg-[#001f3f] text-white w-16 h-16 rounded-2xl shadow-2xl flex items-center justify-center relative hover:scale-110 hover:bg-black transition-all">
                <span class="text-2xl">🛒</span>
                @if(session('keranjang') && count(session('keranjang')) > 0)
                    <span class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] w-6 h-6 flex items-center justify-center rounded-full border-4 border-[#f8f9fc] font-black">
                        {{ count(session('keranjang')) }}
                    </span>
                @endif
            </button>
        </div>

    </div>

    <footer class="bg-white py-10 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-left">
                <p class="font-bold text-[#1e3a8a] text-sm tracking-tight uppercase">SMKN 1 DENPASAR</p>
                <p class="text-[10px] text-gray-400 mt-1 uppercase">© 2026 INSTITUTIONAL EQUIPMENT RENTAL. ALL RIGHTS RESERVED.</p>
            </div>
            <div class="flex gap-6">
                <span class="text-[10px] font-bold text-gray-400 uppercase pb-1 cursor-default">PRIVACY POLICY</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase pb-1 cursor-default">TERMS OF SERVICE</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase pb-1 cursor-default">CONTACT SUPPORT</span>
            </div>
        </div>
    </footer>

    <div id="sidebar" class="sidebar-transition fixed inset-y-0 right-0 w-80 bg-[#f4f5f9] shadow-2xl z-[150] transform translate-x-full">
        <div class="p-8 h-full flex flex-col">
            <div class="flex justify-between items-start mb-8">
                <div class="flex flex-col">
                    <h2 class="font-bold text-[#1e3a8a] text-lg leading-tight">SMK Negeri 1 Denpasar</h2>
                    <p class="text-xs text-gray-400 mt-1">Peminjaman barang</p>
                </div>
                <button onclick="toggleSidebar()" class="text-gray-300 hover:text-red-500 text-2xl">✕</button>
            </div>

            <nav class="flex-grow">
                <ul class="space-y-4">
                    <li>
                        <a href="#hero" onclick="toggleSidebar()" class="flex items-center gap-4 bg-blue-100/50 text-[#1e3a8a] p-4 rounded-xl font-bold text-sm">
                            <span class="w-4 h-4 rounded-full bg-[#1e3a8a]"></span> Home
                        </a>
                    </li>
                    <li>
                        <a href="#panduan" onclick="toggleSidebar()" class="flex items-center gap-4 text-gray-500 p-4 rounded-xl text-sm hover:bg-white transition">
                            <span class="w-4 h-4 rounded-full border-2 border-gray-400"></span> Panduan
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center gap-4 text-gray-500 p-4 rounded-xl text-sm">
                            <span class="w-4 h-4 rounded-full border-2 border-gray-400"></span> Kategori
                        </div>
                        <ul class="ml-12 mt-2 space-y-4">
                            <li>
                                <a href="#ruangan" onclick="toggleSidebar()" class="flex items-center gap-4 text-gray-500 text-sm hover:text-[#1e3a8a]">
                                    <span class="w-3 h-3 rounded-full border-2 border-[#1e3a8a]"></span> Ruangan
                                </a>
                            </li>
                            <li>
                                <a href="#elektronik" onclick="toggleSidebar()" class="flex items-center gap-4 text-gray-500 text-sm hover:text-[#1e3a8a]">
                                    <span class="w-3 h-3 rounded-full border-2 border-[#1e3a8a]"></span> Elektronik
                                </a>
                            </li>
                            <li>
                                <a href="#alat-olahraga" onclick="toggleSidebar()" class="flex items-center gap-4 text-gray-500 text-sm hover:text-[#1e3a8a]">
                                    <span class="w-3 h-3 rounded-full border-2 border-[#1e3a8a]"></span> Alat Olahraga
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="/pesanan" class="flex items-center gap-4 text-gray-500 p-4 rounded-xl text-sm hover:bg-white transition">
                            <span class="w-4 h-4 rounded-full border-2 border-gray-400"></span> Pesanan
                        </a>
                    </li>
                </ul>
            </nav>

            <form action="/logout" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="w-full bg-[#c21807] text-white py-4 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-red-700 transition shadow-lg shadow-red-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div id="cartModal" class="fixed inset-0 z-[160] {{ (session('keranjang') && count(session('keranjang')) > 0) ? '' : 'hidden' }} overflow-y-auto">
        <div class="fixed inset-0 bg-[#001f3f]/40 backdrop-blur-sm" onclick="toggleCartModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-[40px] shadow-2xl overflow-hidden">
                <div class="p-8 border-b flex justify-between items-center">
                    <h3 class="text-xl font-bold text-[#001f3f]">Form Peminjaman</h3>
                    <button onclick="toggleCartModal()" class="text-gray-300 hover:text-red-500 transition text-2xl">✕</button>
                </div>
                
                <form action="/checkout" method="POST" class="p-10">
                    @csrf
                    
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-2xl text-xs font-bold shadow-sm">
                            ⚠️ {{ session('error') }}
                        </div>
                    @endif

                    <form id="formCheckoutAPI">
    @csrf 

    <div class="space-y-6">
        <div class="bg-[#f0f7ff] rounded-[24px] p-6 border border-blue-50">
            <p class="text-[10px] font-bold text-blue-900 uppercase mb-4 tracking-widest">Item Terpilih:</p>
            @if(session('keranjang') && count(session('keranjang')) > 0)
                @foreach(session('keranjang') as $id => $details)
                    <div class="flex justify-between items-center bg-white p-4 rounded-2xl mb-3 shadow-sm">
                        <span class="text-gray-700 font-bold text-xs">{{ $details['nama'] }}</span>
                        <a href="/hapus-keranjang/{{ $id }}" class="text-red-400 hover:text-red-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </a>
                    </div>
                @endforeach
            @else
                <p class="text-sm text-gray-400 italic text-center py-4">Keranjang masih kosong.</p>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Tgl Pinjam</label>
                <input type="date" id="api_tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam') }}" required 
                    class="w-full bg-[#f8f9fc] rounded-2xl p-4 text-xs outline-none mt-1">
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Jam Pinjam</label>
                <input type="time" id="api_jam_pinjam" name="jam_pinjam" value="{{ old('jam_pinjam') }}" required 
                    class="w-full bg-[#f8f9fc] rounded-2xl p-4 text-xs outline-none mt-1">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Tgl Kembali</label>
                <input type="date" id="api_tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali') }}" required 
                    class="w-full bg-[#f8f9fc] rounded-2xl p-4 text-xs outline-none mt-1">
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Jam Kembali</label>
                <input type="time" id="api_jam_kembali" name="jam_kembali" value="{{ old('jam_kembali') }}" required 
                    class="w-full bg-[#f8f9fc] rounded-2xl p-4 text-xs outline-none mt-1">
            </div>
        </div>

        <div>
            <label class="text-[10px] font-bold text-gray-400 uppercase ml-2">Tujuan Peminjaman</label>
            <textarea id="api_keperluan" name="keperluan" rows="3" placeholder="Jelaskan tujuan peminjaman Anda..." required 
                class="w-full bg-[#f8f9fc] rounded-[24px] p-5 text-xs outline-none resize-none mt-1">{{ old('keperluan') }}</textarea>
        </div>

        <div class="mt-10 flex gap-4">
            <button type="button" onclick="toggleCartModal()" class="flex-1 py-4 bg-gray-50 text-gray-400 font-bold rounded-[20px]">Batal</button>
            <button type="button" onclick="eksekusiCheckoutAPI()" @if(!session('keranjang') || count(session('keranjang')) == 0) disabled @endif 
                class="flex-[2] py-4 bg-[#001f3f] text-white font-bold rounded-[20px] disabled:bg-gray-200 disabled:cursor-not-allowed">
                Kirim Permohonan
            </button>
        </div>
    </div>
</form>

    <script>
    // CEK JUMLAH ITEM DI SESSION (Diteruskan dari Backend ke JS)
    const currentCartCount = {{ session('keranjang') ? count(session('keranjang')) : 0 }};

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('translate-x-full');
    }

    function toggleCartModal() {
        const modal = document.getElementById('cartModal');
        if (!modal) return; // Guard clause jika modal tidak ditemukan
        
        modal.classList.toggle('hidden');
        // Kunci scroll jika modal terbuka
        document.body.style.overflow = modal.classList.contains('hidden') ? 'auto' : 'hidden';
    }

    // FUNGSI: Mencegah klik tombol + jika sudah ada 1 item
    function handleAddToCart(event, url) {
        if (currentCartCount >= 1) {
            event.preventDefault();
            showWarning("Batas peminjaman hanya 1 barang! Hapus barang sebelumnya jika ingin mengganti.");
            return false;
        }
        // Jika masih kosong, baru arahkan ke link tambah keranjang
        window.location.href = url;
    }

    function showWarning(msg) {
        const toast = document.getElementById('toast-warning');
        const msgEl = document.getElementById('warning-message');
        
        if(!toast || !msgEl) return;

        toast.classList.remove('animate-slide-in', 'animate-slide-out', 'hidden');
        void toast.offsetWidth; 
        
        msgEl.innerText = msg;
        toast.classList.add('animate-slide-in');

        if (window.warningTimer) {
            clearTimeout(window.warningTimer);
        }

        window.warningTimer = setTimeout(() => {
            toast.classList.remove('animate-slide-in');
            toast.classList.add('animate-slide-out');
            
            setTimeout(() => {
                if (toast.classList.contains('animate-slide-out')) {
                    toast.classList.add('hidden');
                }
            }, 500);
        }, 3000);
    }

    // --- LOGIKA AUTO-OPEN TERBARU ---
    // Dipicu setelah user klik tambah keranjang atau jika ada error validasi backend (session('error'))
    @if(session('success') || session('error'))
        // 1. Munculkan Modal secara otomatis
        const modalElement = document.getElementById('cartModal');
        if (modalElement) {
            modalElement.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // 2. Hilangkan Toast Notification (jika ada) setelah 3 detik
        setTimeout(() => {
            const toast = document.getElementById('toast-notification');
            if(toast) {
                toast.classList.add('animate-slide-out');
                setTimeout(() => toast.remove(), 500);
            }
        }, 3000);
    @endif

  function eksekusiCheckoutAPI() {
    const hostAsli = window.location.origin;

    // Kumpulkan elemen inputan
    const tglPinjam = document.getElementById('api_tgl_pinjam').value;
    const jamPinjam = document.getElementById('api_jam_pinjam').value;
    const tglKembali = document.getElementById('api_tgl_kembali').value;
    const jamKembali = document.getElementById('api_jam_kembali').value;
    const keperluan = document.getElementById('api_keperluan').value;

    // Cek apakah ada kolom yang lupa diisi siswa
    if (!tglPinjam || !jamPinjam || !tglKembali || !jamKembali || !keperluan) {
        Swal.fire({
            icon: 'warning',
            title: 'Isian Belum Lengkap',
            text: 'Harap isi semua kolom tanggal, jam, dan tujuan pinjam!',
            confirmButtonColor: '#001f3f'
        });
        return; 
    }

    const dataPaket = {
        tgl_pinjam: tglPinjam,
        jam_pinjam: jamPinjam,
        tgl_kembali: tglKembali,
        jam_kembali: jamKembali,
        keperluan: keperluan
    };

    // Tembak backend via AJAX Fetch secara silent
    fetch(`${hostAsli}/checkout`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value 
        },
        body: JSON.stringify(dataPaket)
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(hasil) {
        if (hasil.status === 'success') {
            // SweetAlert2 Sukses (Centang Hijau)
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Meminjam!',
                text: hasil.message,
                confirmButtonColor: '#001f3f', 
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/pesanan"; 
                }
            });
        } else {
            // Menangkap balasan error JSON 1 hari dari Laravel dan memunculkan pop-up Silang Merah
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memproses',
                text: hasil.message,
                confirmButtonColor: '#001f3f',
            });
        }
    })
    .catch(function(error) {
        console.error("Terjadi kendala jaringan:", error);
        Swal.fire({
            icon: 'error',
            title: 'Sistem Error',
            text: 'Gagal terhubung ke server backend.',
            confirmButtonColor: '#001f3f',
        });
    });
}
</script>
</body>
</html>