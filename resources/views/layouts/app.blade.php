<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pemesanan Tiket Wisata') }}</title>

        <!-- Google Fonts: Jost (Heading) & Roboto (Body) khas Travela & Metis -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Roboto', sans-serif;
            }
            h1, h2, h3, h4, .font-brand {
                font-family: 'Jost', sans-serif;
            }
            .bg-travela-navy {
                background-color: #13357B;
            }
            .text-travela-navy {
                color: #13357B;
            }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col justify-between">

        @php
            $user = auth()->user();
            $isAdminMode = $user && ($user->hasRole('admin') || $user->hasRole('pengelola') || $user->hasRole('petugas'))
                && (request()->routeIs('admin.*') || request()->routeIs('pengelola.*') || request()->routeIs('petugas.*') || request()->routeIs('wisata.create') || request()->routeIs('wisata.edit') || request()->routeIs('kategori.*') || request()->routeIs('laporan.*'));
        @endphp

        @if ($isAdminMode)
            <!-- METIS ADMIN & PENGELOLA & PETUGAS DASHBOARD LAYOUT -->
            <div class="min-h-screen flex flex-col md:flex-row bg-slate-100">
                <!-- Sidebar Metis -->
                <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col justify-between shrink-0 border-r border-slate-800">
                    <div>
                        <!-- Brand Header -->
                        <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800 bg-slate-950">
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                                <span class="font-brand text-xl font-bold tracking-wider text-white uppercase">Panel Kelola</span>
                            </a>
                            <span class="text-[10px] uppercase font-bold tracking-widest px-2 py-0.5 rounded bg-blue-600 text-white">
                                {{ $user->getRoleNames()->first() ?? 'Staff' }}
                            </span>
                        </div>

                        <!-- Menu Navigasi -->
                        <nav class="p-4 space-y-1 text-sm font-medium">
                            @role('admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Dashboard Utama
                                </a>
                                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Kelola Pengguna
                                </a>
                            @endrole

                            @role('pengelola')
                                <a href="{{ route('pengelola.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('pengelola.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Dashboard Pengelola
                                </a>
                            @endrole

                            @role('petugas')
                                <a href="{{ route('petugas.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Riwayat Verifikasi
                                </a>
                                <a href="{{ route('petugas.checkin') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.checkin') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Check In Tiket
                                </a>
                            @endrole

                            @hasanyrole('admin|pengelola')
                                <div class="pt-3 pb-1 text-[11px] uppercase font-bold tracking-wider text-slate-500 px-4">Destinasi</div>
                                <a href="{{ route('wisata.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('wisata.index') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Katalog Wisata
                                </a>
                                <a href="{{ route('wisata.create') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('wisata.create') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Tambah Wisata Baru
                                </a>
                                <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kategori.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Kategori Destinasi
                                </a>

                                <div class="pt-3 pb-1 text-[11px] uppercase font-bold tracking-wider text-slate-500 px-4">Transaksi</div>
                                <a href="{{ route('pemesanan.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('pemesanan.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Data Pemesanan
                                </a>
                                <a href="{{ route('laporan.index') }}" class="flex items-center px-4 py-2.5 rounded-xl transition {{ request()->routeIs('laporan.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">
                                    Laporan Rekapitulasi
                                </a>
                            @endhasanyrole
                        </nav>
                    </div>

                    <!-- User Footer Sidebar -->
                    <div class="p-4 border-t border-slate-800 bg-slate-950">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-white">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $user->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold p-1">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Konten Utama Metis -->
                <div class="flex-1 flex flex-col min-h-screen">
                    <!-- Topbar Metis -->
                    <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                        <div>
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="text-lg font-bold text-slate-800 font-brand">Panel Manajemen</h1>
                            @endisset
                        </div>
                        <div class="flex items-center space-x-3 text-xs">
                            <a href="{{ route('wisata.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium">
                                Lihat Situs Publik
                            </a>
                        </div>
                    </header>

                    <main class="p-6 md:p-8 flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <!-- TRAVELA TOURISM WEBSITE LAYOUT (UNTUK WISATAWAN & UMUM) -->
            <div>
                <!-- Topbar Travela -->
                <div class="bg-travela-navy text-white text-xs py-2 px-4 sm:px-8 border-b border-white/10 hidden sm:block">
                    <div class="max-w-7xl mx-auto flex items-center justify-between">
                        <div class="text-blue-200 font-medium tracking-wide">
                            Layanan Pemesanan Tiket Destinasi Wisata Indonesia
                        </div>
                        <div class="flex items-center space-x-6">
                            @auth
                                <span class="text-blue-200">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                                <a href="{{ route('profile.edit') }}" class="hover:text-white transition">Profil Saya</a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="hover:text-rose-300 transition">Keluar</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a>
                                <a href="{{ route('register') }}" class="hover:text-white transition">Pendaftaran Akun</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Main Navbar Travela -->
                <nav class="bg-white shadow-md sticky top-0 z-40 border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-20 items-center">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('wisata.index') }}" class="flex items-center space-x-2">
                                    <span class="font-brand text-2xl font-black text-travela-navy tracking-tight uppercase">
                                        Travela
                                    </span>
                                </a>
                            </div>

                            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-gray-700 font-brand">
                                <a href="{{ route('wisata.index') }}" class="transition hover:text-blue-700 {{ request()->routeIs('wisata.index') ? 'text-blue-700 font-bold' : '' }}">
                                    Katalog Destinasi
                                </a>
                                @auth
                                    <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}" class="transition hover:text-blue-700 {{ request()->routeIs('pemesanan.*') ? 'text-blue-700 font-bold' : '' }}">
                                        Pesanan Tiket Saya
                                    </a>
                                    @hasanyrole('admin|pengelola')
                                        <a href="{{ route('dashboard') }}" class="transition hover:text-blue-700 text-indigo-700 font-bold">
                                            Panel Manajemen
                                        </a>
                                    @endhasanyrole
                                @endauth
                            </div>

                            <div class="flex items-center space-x-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                        Masuk
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>

                <!-- Footer Travela -->
                <footer class="bg-slate-950 text-white mt-16 pt-12 pb-6 border-t border-slate-800">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-slate-800 text-sm">
                        <div>
                            <span class="font-brand text-2xl font-black text-white uppercase tracking-tight">Travela</span>
                            <p class="text-slate-400 text-xs mt-3 leading-relaxed">
                                Platform pemesanan tiket destinasi wisata nusantara yang aman, cepat, dan transparan. Jelajahi keindahan Indonesia bersama kami.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-brand text-sm font-bold uppercase tracking-wider text-slate-200 mb-3">Tautan Cepat</h4>
                            <ul class="space-y-2 text-xs text-slate-400">
                                <li><a href="{{ route('wisata.index') }}" class="hover:text-white transition">Katalog Destinasi</a></li>
                                <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-white transition">Pendaftaran Akun</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-sm font-bold uppercase tracking-wider text-slate-200 mb-3">Kebijakan Pemesanan</h4>
                            <p class="text-slate-400 text-xs leading-relaxed">
                                Seluruh tiket pesanan dilengkapi e-tiket resmi dengan batas waktu pembayaran dan perlindungan pengembalian dana (refund) terverifikasi.
                            </p>
                        </div>
                    </div>
                    <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500 pt-6">
                        &copy; {{ date('Y') }} Travela. Seluruh hak cipta dilindungi.
                    </div>
                </footer>
            </div>
        @endif

        <!-- FLOATING WIDGETS -->
        @php
            $currentUser = auth()->user();
            $isHalamanPemesanan = request()->routeIs('pemesanan.index', 'pemesanan.checkout', 'pemesanan.pay');

            $pendingCount = 0;
            $refundCount = 0;

            if ($currentUser && ! $isHalamanPemesanan) {
                \App\Models\Pemesanan::syncExpiredStatuses();

                $pendingCount = \App\Models\Pemesanan::where('user_id', $currentUser->id)
                    ->where('status', 'pending')
                    ->where(function ($q) {
                        $q->whereNull('batas_bayar')->orWhere('batas_bayar', '>', now());
                    })
                    ->count();

                if ($currentUser->hasRole('admin')) {
                    $refundCount = \App\Models\Pemesanan::where('status', 'refund')->count();
                } elseif ($currentUser->hasRole('pengelola')) {
                    $refundCount = \App\Models\Pemesanan::where('status', 'refund')
                        ->whereHas('wisata', fn ($q) => $q->where('user_id', $currentUser->id))
                        ->count();
                }
            }
        @endphp

        <div class="fixed bottom-5 right-5 z-50 flex flex-col gap-3 pointer-events-none">
            <!-- Widget Refund (Admin & Pengelola) -->
            @if ($refundCount > 0)
                <div class="pointer-events-auto w-64 bg-white border-2 border-purple-600 rounded-2xl shadow-2xl p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-purple-900 uppercase font-brand tracking-wider">
                            Pengajuan Refund
                        </span>
                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-purple-600 rounded-full">
                            {{ $refundCount }}
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-600 leading-tight">
                        Terdapat {{ $refundCount }} tiket menunggu keputusan pengembalian dana.
                    </p>
                    <a href="{{ route('pemesanan.index') }}"
                       class="w-full text-center py-2 px-3 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow transition uppercase font-brand">
                        Periksa Refund
                    </a>
                </div>
            @endif

            <!-- Widget Pending -->
            @if ($pendingCount > 0)
                <div class="pointer-events-auto w-64 bg-white border-2 border-amber-500 rounded-2xl shadow-2xl p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-amber-900 uppercase font-brand tracking-wider">
                            Pembayaran Pending
                        </span>
                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-rose-600 rounded-full animate-pulse">
                            {{ $pendingCount }}
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-600 leading-tight">
                        Terdapat {{ $pendingCount }} tiket menunggu pembayaran sebelum waktu habis.
                    </p>
                    <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}"
                       class="w-full text-center py-2 px-3 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow transition uppercase font-brand">
                        Bayar Sekarang
                    </a>
                </div>
            @endif
        </div>
    </body>
</html>