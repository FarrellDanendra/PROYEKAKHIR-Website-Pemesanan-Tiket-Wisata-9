<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>mlaku.io - Pemesanan Tiket Wisata</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Google Fonts & FontAwesome -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/travela.css') }}">
        <link rel="stylesheet" href="{{ asset('css/admin-rubick.css') }}">
        <script src="{{ asset('js/theme.js') }}" defer></script>

        <style>
            body {
                font-family: 'Roboto', sans-serif;
            }
            h1, h2, h3, h4, .font-brand {
                font-family: 'Jost', sans-serif;
            }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col justify-between">

        @php
            $user = auth()->user();
            $isAdminMode = $user && (
                $user->hasRole('petugas') ||
                (($user->hasRole('admin') || $user->hasRole('pengelola')) && (
                    request()->routeIs('admin.*') || request()->routeIs('pengelola.*') ||
                    request()->routeIs('wisata.manage') || request()->routeIs('wisata.create') || request()->routeIs('wisata.edit') ||
                    request()->routeIs('kategori.*') || request()->routeIs('laporan.*') ||
                    request()->routeIs('pemesanan.*') || request()->routeIs('profile.*')
                ))
            );
        @endphp

        <x-toast-notifications :is-admin="$isAdminMode" />

        @if ($isAdminMode)
            <!-- RUBICK ADMIN, PENGELOLA & PETUGAS DASHBOARD LAYOUT -->
            <div x-data="{ sidebarOpen: true, mobileSidebarOpen: false }"
                 class="rubick-wrapper p-3 md:p-5 flex flex-col md:flex-row gap-0">
                <!-- Mobile Header -->
                <div class="flex md:hidden items-center justify-between px-4 py-3 text-white mb-2">
                    <a href="{{ route('dashboard') }}" class="font-brand text-xl font-bold tracking-wide text-white">
                        mlaku.io
                    </a>
                    <button type="button" @click="mobileSidebarOpen = !mobileSidebarOpen"
                            class="p-2 rounded-lg bg-white/10 text-white hover:bg-white/20 transition"
                            aria-label="Toggle Menu Sidebar">
                        <i class="fas" :class="mobileSidebarOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>

                <!-- Sidebar Rubick -->
                <aside id="rubick-sidebar"
                       :class="[
                           mobileSidebarOpen ? 'flex' : 'hidden',
                           sidebarOpen ? 'md:flex' : 'md:hidden'
                       ]"
                       class="rubick-sidebar text-white flex-col shrink-0 pr-4 pb-6 overflow-y-auto rubick-sidebar-scroll md:sticky md:top-5 md:max-h-[calc(100vh-2.5rem)]">
                    <!-- Brand Header (Tanpa Icon) -->
                    <div class="h-16 px-4 flex items-center justify-between border-b border-white/10 mb-5 shrink-0">
                        <a href="{{ route('dashboard') }}" class="font-brand text-xl font-extrabold tracking-wide text-white">
                            mlaku.io
                        </a>
                        <span class="text-[10px] uppercase font-bold tracking-wider px-2.5 py-0.5 rounded-full bg-white/15 text-blue-100">
                            {{ $user->getRoleNames()->first() ?? 'Staff' }}
                        </span>
                    </div>

                    <!-- Menu Navigasi Sidebar -->
                    <nav class="space-y-1.5">
                        @role('admin')
                            <a href="{{ route('admin.dashboard') }}" class="rubick-menu-item {{ request()->routeIs('admin.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-home w-5 text-center"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="rubick-menu-item {{ request()->routeIs('admin.users.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-users w-5 text-center"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                            <a href="{{ route('kategori.index') }}" class="rubick-menu-item {{ request()->routeIs('kategori.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-tags w-5 text-center"></i>
                                <span>Kategori</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="rubick-menu-item {{ request()->routeIs('laporan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-chart-bar w-5 text-center"></i>
                                <span>Laporan Rekap</span>
                            </a>
                            <a href="{{ route('admin.promo.index') }}" class="rubick-menu-item {{ request()->routeIs('admin.promo.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-percent w-5 text-center"></i>
                                <span>Promo Tiket</span>
                            </a>
                        @endrole

                        @role('pengelola')
                            <a href="{{ route('pengelola.dashboard') }}" class="rubick-menu-item {{ request()->routeIs('pengelola.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-home w-5 text-center"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('wisata.manage') }}" class="rubick-menu-item {{ request()->routeIs('wisata.manage', 'wisata.create', 'wisata.edit') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-map-marked-alt w-5 text-center"></i>
                                <span>Kelola Wisata</span>
                            </a>
                            <a href="{{ route('pemesanan.index') }}" class="rubick-menu-item {{ request()->routeIs('pemesanan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-ticket-alt w-5 text-center"></i>
                                <span>Data Pemesanan</span>
                            </a>
                            <a href="{{ route('pengelola.penarikan.index') }}" class="rubick-menu-item {{ request()->routeIs('pengelola.penarikan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-money-bill-wave w-5 text-center"></i>
                                <span>Penarikan Dana</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="rubick-menu-item {{ request()->routeIs('laporan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-chart-bar w-5 text-center"></i>
                                <span>Laporan Rekap</span>
                            </a>
                        @endrole

                        @role('petugas')
                            <a href="{{ route('petugas.dashboard') }}" class="rubick-menu-item {{ request()->routeIs('petugas.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-history w-5 text-center"></i>
                                <span>Riwayat Verifikasi</span>
                            </a>
                            <a href="{{ route('petugas.checkin') }}" class="rubick-menu-item {{ request()->routeIs('petugas.checkin') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-qrcode w-5 text-center"></i>
                                <span>Check In Tiket</span>
                            </a>
                        @endrole
                    </nav>
                </aside>

                <!-- Konten Utama Rubick -->
                <div class="rubick-content flex-1 flex flex-col min-w-0 p-5 md:p-7 shadow-2xl">
                    <!-- Topbar Rubick -->
                    <header class="pb-5 mb-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 text-sm text-slate-500">
                            <button type="button"
                                    @click="sidebarOpen = !sidebarOpen"
                                    class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-[#1C3FAA] hover:border-[#1C3FAA]/40 shadow-sm transition"
                                    title="Buka / Tutup Sidebar">
                                <i class="fas" :class="sidebarOpen ? 'fa-bars-staggered' : 'fa-bars'"></i>
                            </button>

                            <div class="flex items-center gap-2">
                                <span class="text-[#1C3FAA] font-semibold">mlaku.io</span>
                                <i class="fas fa-chevron-right text-[10px]"></i>
                                @isset($header)
                                    <div class="text-slate-700 font-semibold">{{ $header }}</div>
                                @else
                                    <span class="text-slate-700 font-semibold">Dashboard</span>
                                @endisset
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <x-notifikasi-bell />

                            @unlessrole('petugas')
                                <a href="{{ route('wisata.index') }}" class="px-3.5 py-2 rounded-full bg-white border border-slate-200 text-slate-700 hover:text-[#1C3FAA] hover:border-[#1C3FAA]/30 text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                                    <i class="fas fa-external-link-alt text-[11px]"></i>
                                    <span>Situs Publik</span>
                                </a>
                            @endunlessrole

                            <!-- Dropdown Profil Bulat (Profil Saya & Logout) -->
                            <div class="relative" x-data="{ profileOpen: false }" @click.outside="profileOpen = false">
                                <button type="button"
                                        @click="profileOpen = !profileOpen"
                                        class="w-10 h-10 rounded-full bg-[#1C3FAA] hover:bg-blue-800 text-white font-bold text-xs flex items-center justify-center shadow-md ring-2 ring-white transition focus:outline-none"
                                        title="{{ $user->name }}">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </button>

                                <div x-show="profileOpen" x-transition
                                     style="display: none;"
                                     class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
                                    <div class="px-4 py-3 bg-slate-50 border-b border-slate-100">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-blue-100 text-[#1C3FAA]">
                                            {{ $user->getRoleNames()->first() ?? $user->role }}
                                        </span>
                                    </div>
                                    <div class="p-1.5 space-y-1">
                                        <a href="{{ route('profile.edit') }}"
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#1C3FAA] transition">
                                            <i class="fas fa-user-cog w-4 text-center"></i>
                                            <span>Profil Saya</span>
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition text-left">
                                                <i class="fas fa-sign-out-alt w-4 text-center"></i>
                                                <span>Keluar (Logout)</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <!-- MLAKU.IO PUBLIC TOURISM LAYOUT (UNTUK WISATAWAN & UMUM) -->
            <div class="flex flex-col min-h-screen">
                <!-- Topbar (Tanpa Icon Sosmed) -->
                <div class="bg-travela-navy text-white text-xs py-2.5 px-4 sm:px-8 border-b border-white/10 hidden sm:block">
                    <div class="max-w-7xl mx-auto flex items-center justify-between">
                        <span class="text-blue-200 font-medium">
                            Platform Pemesanan Tiket Destinasi Wisata Resmi di Indonesia
                        </span>
                        <div class="flex items-center space-x-5 font-medium">
                            @auth
                                <span class="text-blue-200"><i class="fas fa-user-circle mr-1"></i> {{ auth()->user()->name }}</span>
                                <a href="{{ route('dashboard') }}" class="hover:text-blue-200 transition"><i class="fas fa-home mr-1"></i> Dashboard Saya</a>
                                <a href="{{ route('profile.edit') }}" class="hover:text-blue-200 transition">Profil</a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="hover:text-rose-300 transition">Keluar</button>
                                </form>
                            @else
                                <a href="{{ route('register') }}" class="hover:text-blue-200 transition"><i class="fas fa-user mr-1"></i> Daftar</a>
                                <a href="{{ route('login') }}" class="hover:text-blue-200 transition"><i class="fas fa-sign-in-alt mr-1"></i> Masuk</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Main Navbar mlaku.io -->
                <nav x-data="{ mobileOpen: false }" class="bg-white shadow-sm sticky top-0 z-40 border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-20 items-center">
                            <div class="flex items-center">
                                <a href="{{ route('wisata.index') }}" class="font-brand text-3xl font-extrabold text-travela-navy tracking-tight">
                                    mlaku.io
                                </a>
                            </div>

                            <div id="travela-nav-links" class="hidden md:flex items-center space-x-2 text-sm font-semibold text-gray-700 font-brand">
                                <a href="{{ route('wisata.index') }}#home" data-nav-section="home"
                                   class="travela-nav-link px-3.5 py-2 rounded-md transition {{ request()->routeIs('wisata.index') ? 'bg-travela-navy text-white' : 'hover:text-travela-navy' }}">
                                    Home
                                </a>
                                <a href="{{ route('wisata.index') }}#destinasi" data-nav-section="destinasi"
                                   class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-travela-navy">
                                    Destinasi
                                </a>
                                <a href="{{ route('wisata.index') }}#about" data-nav-section="about"
                                   class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-travela-navy">
                                    Tentang Kami
                                </a>
                                <a href="{{ route('wisata.index') }}#services" data-nav-section="services"
                                   class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-travela-navy">
                                    Layanan
                                </a>
                            </div>

                            <div class="flex items-center space-x-2 sm:space-x-3">
                                @auth
                                    <x-notifikasi-bell />
                                    <a href="{{ route('dashboard') }}" class="hidden sm:inline-block px-6 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="hidden sm:inline-block px-6 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                        Pesan Tiket
                                    </a>
                                @endauth

                                <!-- Mobile Hamburger Button -->
                                <button type="button" @click="mobileOpen = !mobileOpen"
                                        class="md:hidden w-10 h-10 rounded-xl bg-slate-100 text-travela-navy flex items-center justify-center hover:bg-blue-50 transition">
                                    <i class="fas" :class="mobileOpen ? 'fa-times' : 'fa-bars'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Dropdown Menu -->
                        <div x-show="mobileOpen" x-transition style="display: none;" class="md:hidden pb-4 pt-2 border-t border-gray-100 space-y-1 text-sm font-semibold font-brand">
                            <a href="{{ route('wisata.index') }}#home" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-travela-navy">Home</a>
                            <a href="{{ route('wisata.index') }}#destinasi" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-travela-navy">Destinasi</a>
                            <a href="{{ route('wisata.index') }}#about" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-travela-navy">Tentang Kami</a>
                            <a href="{{ route('wisata.index') }}#services" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-travela-navy">Layanan</a>
                            @auth
                                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-travela-navy font-bold hover:bg-blue-50">Dashboard</a>
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50">Profil Saya</a>
                                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50 font-bold">Keluar</button>
                                </form>
                            @else
                                <div class="flex gap-2 pt-2">
                                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 bg-travela-navy text-white text-xs font-bold rounded-full">Masuk</a>
                                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 bg-slate-100 text-travela-navy text-xs font-bold rounded-full">Daftar</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>

                <!-- Footer mlaku.io -->
                <footer class="bg-[#14141F] text-white pt-14 pb-8 border-t border-slate-800">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/10 text-sm">
                        <div class="space-y-3">
                            <h4 class="font-brand text-2xl font-extrabold text-white tracking-tight">mlaku.io</h4>
                            <p class="text-slate-300 text-xs leading-relaxed">
                                Platform pemesanan tiket wisata resmi di Indonesia untuk perjalanan yang praktis, aman, dan terverifikasi secara digital.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-brand text-base font-bold text-white mb-4">Navigasi</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('wisata.index') }}#home" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Beranda</a></li>
                                <li><a href="{{ route('wisata.index') }}#destinasi" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Destinasi Populer</a></li>
                                <li><a href="{{ route('wisata.index') }}#about" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Tentang Kami</a></li>
                                <li><a href="{{ route('wisata.index') }}#services" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Layanan Kami</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-base font-bold text-white mb-4">Akun &amp; Bantuan</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                @auth
                                    <li><a href="{{ route('dashboard') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Dashboard &amp; Tiket Saya</a></li>
                                    <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Pengaturan Profil</a></li>
                                @else
                                    <li><a href="{{ route('login') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Masuk Akun</a></li>
                                    <li><a href="{{ route('register') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Daftar Akun Baru</a></li>
                                @endauth
                                <li><a href="{{ route('wisata.index') }}#newsletter" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Promo &amp; Penawaran</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-base font-bold text-white mb-4">Hubungi Kami</h4>
                            <ul class="space-y-2.5 text-xs text-slate-300">
                                <li><i class="fas fa-map-marker-alt mr-2 text-blue-400"></i> Yogyakarta, Indonesia</li>
                                <li><i class="fas fa-envelope mr-2 text-blue-400"></i> halo@mlaku.io</li>
                                <li><i class="fas fa-phone mr-2 text-blue-400"></i> +62 812 3456 7890</li>
                            </ul>
                        </div>
                    </div>
                    <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-400 pt-6">
                        &copy; {{ date('Y') }} <span class="text-white font-semibold">mlaku.io</span>. Seluruh hak cipta dilindungi.
                    </div>
                </footer>
            </div>
        @endif

        <!-- FLOATING WIDGETS -->
        @php
            $currentUser = auth()->user();
            $isHalamanPemesanan = request()->routeIs('pemesanan.index', 'pemesanan.checkout', 'pemesanan.pay', 'wisatawan.dashboard');

            $pendingCount = 0;
            $refundCount = 0;

            if ($currentUser && ! $isHalamanPemesanan) {
                \App\Models\Pemesanan::syncExpiredStatuses();

                if ($currentUser->hasRole('wisatawan')) {
                    $pendingCount = \App\Models\Pemesanan::where('user_id', $currentUser->id)
                        ->where('status', 'pending')
                        ->where(function ($q) {
                            $q->whereNull('batas_bayar')->orWhere('batas_bayar', '>', now());
                        })
                        ->count();
                }

                if ($currentUser->hasRole('pengelola')) {
                    $refundCount = \App\Models\Pemesanan::where('status', 'refund')
                        ->whereHas('wisata', fn ($q) => $q->where('user_id', $currentUser->id))
                        ->count();
                }
            }
        @endphp

        <div class="fixed bottom-5 right-5 z-50 flex flex-col gap-3 pointer-events-none">
            <!-- Widget Refund (Khusus Pengelola) -->
            @if ($refundCount > 0)
                <div class="pointer-events-auto w-64 bg-white border border-blue-200 rounded-2xl shadow-2xl p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#1C3FAA] uppercase font-brand tracking-wider">
                            Pengajuan Refund
                        </span>
                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-[#1C3FAA] rounded-full">
                            {{ $refundCount }}
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-tight">
                        Terdapat {{ $refundCount }} tiket menunggu keputusan pengembalian dana.
                    </p>
                    <a href="{{ route('pemesanan.index') }}"
                       class="w-full text-center py-2 px-3 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold rounded-full shadow transition uppercase font-brand">
                        Periksa Refund
                    </a>
                </div>
            @endif

            <!-- Widget Pending (Dengan Tombol X untuk Menutup/Menghapus Widget) -->
            @if ($pendingCount > 0)
                <div x-data="{ show: !sessionStorage.getItem('dismissed_pending_widget_{{ $pendingCount }}') }"
                     x-show="show"
                     x-transition
                     class="pointer-events-auto w-64 bg-white border border-blue-200 rounded-2xl shadow-2xl p-4 flex flex-col gap-2 relative">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-travela-navy uppercase font-brand tracking-wider">
                                Pembayaran Pending
                            </span>
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-blue-600 rounded-full animate-pulse">
                                {{ $pendingCount }}
                            </span>
                        </div>
                        <button type="button"
                                @click="show = false; sessionStorage.setItem('dismissed_pending_widget_{{ $pendingCount }}', '1')"
                                title="Tutup pengingat"
                                class="w-6 h-6 rounded-full bg-slate-100 hover:bg-rose-100 text-slate-500 hover:text-rose-600 flex items-center justify-center transition">
                            <i class="fas fa-times text-[11px]"></i>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-tight">
                        Terdapat {{ $pendingCount }} tiket menunggu pembayaran sebelum waktu habis.
                    </p>
                    <a href="{{ route('wisatawan.dashboard') }}"
                       class="w-full text-center py-2 px-3 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition uppercase font-brand">
                        Bayar Sekarang
                    </a>
                </div>
            @endif
        </div>
    </body>
</html>
