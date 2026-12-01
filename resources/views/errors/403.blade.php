<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak - mlaku.io</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8 sm:p-10 text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100">
            <i class="fas fa-user-lock text-2xl"></i>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-100 text-rose-700">
                403 &bull; Role Tidak Sesuai
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                Akses Halaman Ditolak
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $exception?->getMessage() ?: 'Maaf, role akun Anda tidak memiliki izin untuk mengakses atau mengelola halaman ini.' }}
            </p>
        </div>

        <div class="pt-3 flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="w-full sm:w-auto px-6 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow transition">
                    Kembali ke Dashboard
                </a>
            @endauth
            <a href="{{ route('wisata.index') }}"
               class="w-full sm:w-auto px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-full transition">
                Ke Beranda mlaku.io
            </a>
        </div>
    </div>
</body>
</html>
