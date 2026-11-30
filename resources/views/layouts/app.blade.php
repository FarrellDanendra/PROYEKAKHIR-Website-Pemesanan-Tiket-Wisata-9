<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pemesanan Tiket Wisata') }}</title>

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
                    request()->routeIs('wisata.create') || request()->routeIs('wisata.edit') ||
                    request()->routeIs('kategori.*') || request()->routeIs('laporan.*')
                ))
            );
        @endphp

        @if ($isAdminMode)
            <!-- RUBICK ADMIN & PENGELOLA & PETUGAS DASHBOARD LAYOUT -->
            <div class="rubick-wrapper p-3 md:p-5 flex flex-col md:flex-row gap-0">
                <!-- Mobile Header -->
                <div class="flex md:hidden items-center justify-between px-4 py-3 text-white mb-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <i class="fas fa-map-marked-alt text-xl"></i>
                        <span class="font-brand text-xl font-bold tracking-wide">Travela</span>
                    </a>
                    <button id="mobile-sidebar-toggle" type="button" class="p-2 rounded-lg bg-white/10 text-white">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>

                <!-- Sidebar Rubick -->
                <aside id="rubick-sidebar" class="hidden md:flex rubick-sidebar text-white flex-col justify-between shrink-0 pr-4 pb-6">
                    <div>
                        <!-- Brand Header -->
                        <div class="h-16 px-4 flex items-center justify-between border-b border-white/10 mb-5">
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                                    <i class="fas fa-layer-group text-white text-sm"></i>
                                </div>
                                <span class="font-brand text-lg font-bold tracking-wide text-white">Travela</span>
                            </a>
                            <span class="text-[10px] uppercase font-bold tracking-wider px-2.5 py-0.5 rounded-full bg-white/15 text-blue-100">
                                {{ $user->getRoleNames()->first() ?? 'Staff' }}
                            </span>
                        </div>

                        <!-- Menu Navigasi -->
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
                            @endrole

                            @role('pengelola')
                                <a href="{{ route('pengelola.dashboard') }}" class="rubick-menu-item {{ request()->routeIs('pengelola.dashboard') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-home w-5 text-center"></i>
                                    <span>Dashboard</span>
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

                            @hasanyrole('admin|pengelola')
                                <div class="my-4 border-t border-white/10"></div>
                                <div class="px-4 pb-1 text-[10px] uppercase font-bold tracking-widest text-blue-200/60">Destinasi</div>
                                <a href="{{ route('wisata.index') }}" class="rubick-menu-item {{ request()->routeIs('wisata.index') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-map-marker-alt w-5 text-center"></i>
                                    <span>Katalog Wisata</span>
                                </a>
                                <a href="{{ route('wisata.create') }}" class="rubick-menu-item {{ request()->routeIs('wisata.create') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-plus-circle w-5 text-center"></i>
                                    <span>Tambah Wisata</span>
                                </a>
                                <a href="{{ route('kategori.index') }}" class="rubick-menu-item {{ request()->routeIs('kategori.*') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-tags w-5 text-center"></i>
                                    <span>Kategori</span>
                                </a>

                                <div class="my-4 border-t border-white/10"></div>
                                <div class="px-4 pb-1 text-[10px] uppercase font-bold tracking-widest text-blue-200/60">Transaksi</div>
                                <a href="{{ route('pemesanan.index') }}" class="rubick-menu-item {{ request()->routeIs('pemesanan.*') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-ticket-alt w-5 text-center"></i>
                                    <span>Data Pemesanan</span>
                                </a>
                                <a href="{{ route('laporan.index') }}" class="rubick-menu-item {{ request()->routeIs('laporan.*') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-chart-bar w-5 text-center"></i>
                                    <span>Laporan Rekap</span>
                                </a>
                                <a href="{{ route('admin.promo.index') }}" class="rubick-menu-item {{ request()->routeIs('admin.promo.*') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-percent w-5 text-center"></i>
                                    <span>Promo Tiket</span>
                                </a>
                            @endhasanyrole

                            <div class="my-4 border-t border-white/10"></div>
                            <a href="{{ route('profile.edit') }}" class="rubick-menu-item {{ request()->routeIs('profile.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-user-cog w-5 text-center"></i>
                                <span>Profil Saya</span>
                            </a>
                        </nav>
                    </div>

                    <!-- User Footer Sidebar -->
                    <div class="mt-8 mx-2 p-3.5 rounded-2xl bg-white/10 border border-white/10">
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-blue-200 truncate">{{ $user->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" title="Keluar" class="w-8 h-8 rounded-full bg-rose-500/20 hover:bg-rose-500 text-rose-200 hover:text-white flex items-center justify-center transition">
                                    <i class="fas fa-sign-out-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Konten Utama Rubick -->
                <div class="rubick-content flex-1 flex flex-col min-w-0 p-5 md:p-7 shadow-2xl">
                    <!-- Topbar Rubick -->
                    <header class="pb-5 mb-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-sm text-slate-500">
                            <span class="text-[#1C3FAA] font-semibold">Aplikasi</span>
                            <i class="fas fa-chevron-right text-[10px]"></i>
                            @isset($header)
                                <div class="text-slate-700 font-semibold">{{ $header }}</div>
                            @else
                                <span class="text-slate-700 font-semibold">Dashboard</span>
                            @endisset
                        </div>

                        <div class="flex items-center space-x-3">
                            <x-notifikasi-bell />

                            @unlessrole('petugas')
                                <a href="{{ route('wisata.index') }}" class="px-3.5 py-2 rounded-full bg-white border border-slate-200 text-slate-700 hover:text-[#1C3FAA] hover:border-[#1C3FAA]/30 text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                                    <i class="fas fa-external-link-alt text-[11px]"></i>
                                    <span>Situs Publik</span>
                                </a>
                            @endunlessrole

                            <a href="{{ route('profile.edit') }}" class="w-9 h-9 rounded-full bg-[#1C3FAA] text-white font-bold text-xs flex items-center justify-center shadow-md" title="{{ $user->name }}">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </a>
                        </div>
                    </header>

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <!-- TRAVELA TOURISM WEBSITE LAYOUT (UNTUK WISATAWAN & UMUM) -->
            <div class="flex flex-col min-h-screen">
                <!-- Topbar Travela -->
                <div class="bg-travela-navy text-white text-xs py-2.5 px-4 sm:px-8 border-b border-white/10 hidden sm:block">
                    <div class="max-w-7xl mx-auto flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <a href="#" class="w-6 h-6 rounded-full border border-white/40 flex items-center justify-center hover:bg-white hover:text-[#13357B] transition"><i class="fab fa-twitter text-[10px]"></i></a>
                            <a href="#" class="w-6 h-6 rounded-full border border-white/40 flex items-center justify-center hover:bg-white hover:text-[#13357B] transition"><i class="fab fa-facebook-f text-[10px]"></i></a>
                            <a href="#" class="w-6 h-6 rounded-full border border-white/40 flex items-center justify-center hover:bg-white hover:text-[#13357B] transition"><i class="fab fa-linkedin-in text-[10px]"></i></a>
                            <a href="#" class="w-6 h-6 rounded-full border border-white/40 flex items-center justify-center hover:bg-white hover:text-[#13357B] transition"><i class="fab fa-instagram text-[10px]"></i></a>
                            <a href="#" class="w-6 h-6 rounded-full border border-white/40 flex items-center justify-center hover:bg-white hover:text-[#13357B] transition"><i class="fab fa-youtube text-[10px]"></i></a>
                        </div>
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
                                <a href="{{ route('register') }}" class="hover:text-blue-200 transition"><i class="fas fa-user mr-1"></i> Register</a>
                                <a href="{{ route('login') }}" class="hover:text-blue-200 transition"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Main Navbar Travela -->
                <nav x-data="{ mobileOpen: false }" class="bg-white shadow-sm sticky top-0 z-40 border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-20 items-center">
                            <div class="flex items-center">
                                <a href="{{ route('wisata.index') }}" class="flex items-center space-x-2.5">
                                    <i class="fas fa-map-marker-alt text-3xl text-travela-navy"></i>
                                    <span class="font-brand text-3xl font-extrabold text-travela-navy tracking-tight">
                                        Travela
                                    </span>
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
                                @auth
                                    <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}"
                                       class="px-3.5 py-2 rounded-md transition {{ request()->routeIs('pemesanan.*') ? 'bg-travela-navy text-white' : 'hover:text-travela-navy' }}">
                                        Pesanan Saya
                                    </a>
                                    @hasanyrole('admin|pengelola|petugas')
                                        <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-md transition text-travela-navy font-bold">
                                            Panel Kelola
                                        </a>
                                    @endhasanyrole
                                @endauth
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
                                <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-travela-navy">Pesanan Saya</a>
                                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-travela-navy font-bold hover:bg-blue-50">Dashboard</a>
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50">Profil Saya</a>
                                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50 font-bold">Keluar</button>
                                </form>
                            @else
                                <div class="flex gap-2 pt-2">
                                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 bg-travela-navy text-white text-xs font-bold rounded-full">Login</a>
                                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 bg-slate-100 text-travela-navy text-xs font-bold rounded-full">Register</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>

                <!-- Footer Travela -->
                <footer class="bg-[#14141F] text-white pt-14 pb-8 border-t border-slate-800">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/10 text-sm">
                        <div>
                            <h4 class="font-brand text-lg font-bold text-white mb-4">Get In Touch</h4>
                            <ul class="space-y-2.5 text-xs text-slate-300">
                                <li><i class="fas fa-map-marker-alt mr-2 text-blue-400"></i> Jl. Nusantara No. 123, Indonesia</li>
                                <li><i class="fas fa-envelope mr-2 text-blue-400"></i> info@travela-wisata.id</li>
                                <li><i class="fas fa-phone mr-2 text-blue-400"></i> +62 812 3456 7890</li>
                            </ul>
                            <div class="flex items-center space-x-2 mt-4">
                                <a href="#" class="w-8 h-8 rounded-full bg-travela-navy flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-facebook-f text-xs"></i></a>
                                <a href="#" class="w-8 h-8 rounded-full bg-travela-navy flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-twitter text-xs"></i></a>
                                <a href="#" class="w-8 h-8 rounded-full bg-travela-navy flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-instagram text-xs"></i></a>
                                <a href="#" class="w-8 h-8 rounded-full bg-travela-navy flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-linkedin-in text-xs"></i></a>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-brand text-lg font-bold text-white mb-4">Company</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('wisata.index') }}#about" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Tentang Kami</a></li>
                                <li><a href="{{ route('wisata.index') }}#services" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Layanan Kami</a></li>
                                <li><a href="{{ route('wisata.index') }}#destinasi" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Katalog Destinasi</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-lg font-bold text-white mb-4">Support</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('login') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Masuk Akun</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Daftar Akun</a></li>
                                @auth
                                    <li><a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-1.5"></i> Tiket Saya</a></li>
                                @endauth
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-lg font-bold text-white mb-4">Kebijakan Pemesanan</h4>
                            <p class="text-slate-300 text-xs leading-relaxed">
                                Seluruh tiket dilengkapi e-ticket resmi terverifikasi, batas waktu pembayaran otomatis, serta jaminan pengembalian dana (refund) sesuai ketentuan.
                            </p>
                        </div>
                    </div>
                    <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-400 pt-6">
                        &copy; {{ date('Y') }} <span class="text-white font-semibold">Travela</span>. All Rights Reserved.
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

            <!-- Widget Pending -->
            @if ($pendingCount > 0)
                <div class="pointer-events-auto w-64 bg-white border border-blue-200 rounded-2xl shadow-2xl p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-travela-navy uppercase font-brand tracking-wider">
                            Pembayaran Pending
                        </span>
                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-blue-600 rounded-full animate-pulse">
                            {{ $pendingCount }}
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-tight">
                        Terdapat {{ $pendingCount }} tiket menunggu pembayaran sebelum waktu habis.
                    </p>
                    <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}"
                       class="w-full text-center py-2 px-3 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition uppercase font-brand">
                        Bayar Sekarang
                    </a>
                </div>
            @endif
        </div>
    </body>
</html>
