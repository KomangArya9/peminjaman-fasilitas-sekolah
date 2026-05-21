<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduHub Skensa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#f0f2f5] flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-[20px] shadow-sm w-full max-w-sm text-center border border-gray-100">
        <img src="{{ asset('img/logo-smk-1.jpg') }}" class="w-32 mx-auto mb-8" alt="Logo SMK 1">
        
        <form action="/proses-login" method="POST" class="space-y-4">
            @csrf <!-- WAJIB ADA AGAR TIDAK ERROR 419 -->
            <input type="email" name="email" placeholder="Email" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#001f3f] outline-none shadow-sm" required>
            <input type="password" name="password" placeholder="Password" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#001f3f] outline-none shadow-sm" required>
            <button type="submit" class="w-full bg-[#001f3f] text-white py-3 rounded-lg font-bold hover:bg-black transition-all shadow-md mt-6">Log In</button>
        </form>
    </div>

    @if(session('error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ session('error') }}", confirmButtonColor: '#001f3f' });
    </script>
    @endif
</body>
</html>