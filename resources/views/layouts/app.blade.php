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
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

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
            <div x-data="{
                    sidebarOpen: localStorage.getItem('mlaku_sidebar_open') !== 'false',
                    mobileSidebarOpen: false,
                    toggleSidebar() {
                        this.sidebarOpen = !this.sidebarOpen;
                        localStorage.setItem('mlaku_sidebar_open', this.sidebarOpen ? 'true' : 'false');
                    }
                 }"
                 class="rubick-wrapper p-3 md:p-5 flex flex-col md:flex-row gap-0">
                <!-- Mobile Header -->
                <div class="flex md:hidden items-center justify-between px-4 py-3 text-white mb-2">
                    <a href="{{ route('dashboard') }}" class="font-brand text-xl font-bold tracking-wide text-white">
                        mlaku.io
                    </a>
                    <button type="button" @click="mobileSidebarOpen = !mobileSidebarOpen"
                            class="p-2 rounded-lg bg-white/10 text-white hover:bg-white/20 transition"
                            aria-label="Toggle Menu Sidebar">
                        <i class="fas transition-transform duration-300" :class="mobileSidebarOpen ? 'fa-times rotate-90' : 'fa-bars'"></i>
                    </button>
                </div>

                <!-- Mobile Backdrop Overlay -->
                <div x-show="mobileSidebarOpen"
                     x-transition:enter="transition-opacity ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="mobileSidebarOpen = false"
                     style="display: none;"
                     class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-[2px] md:hidden"></div>

                <!-- Sidebar Rubick (Collapsible di Desktop, Smooth Slide-in Drawer di Mobile) -->
                <aside id="rubick-sidebar"
                       :class="[
                           mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0',
                           sidebarOpen ? 'pr-4' : 'rubick-sidebar-collapsed px-2'
                       ]"
                       class="rubick-sidebar text-white flex flex-col shrink-0 pb-6 overflow-y-auto rubick-sidebar-scroll fixed inset-y-0 left-0 z-50 transition-transform duration-300 ease-out md:sticky md:top-5 md:inset-y-auto md:z-auto md:max-h-[calc(100vh-2.5rem)]">
                    <!-- Brand Header (Hanya Logo mlaku.io) -->
                    <div class="h-16 flex items-center border-b border-white/10 mb-5 shrink-0"
                         :class="sidebarOpen ? 'px-4 justify-between md:justify-start' : 'justify-center px-1'">
                        <a href="{{ route('dashboard') }}" class="font-brand text-xl font-extrabold tracking-wide text-white">
                            <span x-show="sidebarOpen">mlaku.io</span>
                            <span x-show="!sidebarOpen" style="display: none;" title="mlaku.io">M</span>
                        </a>
                        <button type="button"
                                @click="mobileSidebarOpen = false"
                                class="md:hidden w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition"
                                aria-label="Tutup Menu Sidebar">
                            <i class="fas fa-times text-sm"></i>
                        </button>
                    </div>

                    <!-- Menu Navigasi Sidebar -->
                    <nav class="space-y-1.5 flex-1">
                        @role('admin')
                            @php
                                $pendingPengelolaNav = \App\Models\PengajuanPengelola::where('status', \App\Models\PengajuanPengelola::STATUS_MENUNGGU)->count();
                            @endphp
                            <a href="{{ route('admin.dashboard') }}" title="Dashboard"
                               class="rubick-menu-item {{ request()->routeIs('admin.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-home w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Dashboard</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}" title="Kelola Pengguna"
                               class="rubick-menu-item {{ request()->routeIs('admin.users.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-users w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Kelola Pengguna</span>
                            </a>
                            <a href="{{ route('admin.verifikasi-pengelola.index') }}" title="Verifikasi Pengelola"
                               class="rubick-menu-item {{ request()->routeIs('admin.verifikasi-pengelola.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-user-check w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen" class="flex-1 flex items-center justify-between">
                                    <span>Verifikasi Pengelola</span>
                                    @if ($pendingPengelolaNav > 0)
                                        <span class="ml-2 px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-400 text-slate-900">{{ $pendingPengelolaNav }}</span>
                                    @endif
                                </span>
                            </a>
                            <a href="{{ route('kategori.index') }}" title="Kategori"
                               class="rubick-menu-item {{ request()->routeIs('kategori.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-tags w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Kategori</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" title="Laporan Rekap"
                               class="rubick-menu-item {{ request()->routeIs('laporan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-chart-bar w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Laporan Rekap</span>
                            </a>
                            <a href="{{ route('admin.promo.index') }}" title="Promo Tiket"
                               class="rubick-menu-item {{ request()->routeIs('admin.promo.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-percent w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Promo Tiket</span>
                            </a>
                        @endrole

                        @role('pengelola')
                            <a href="{{ route('pengelola.dashboard') }}" title="Dashboard"
                               class="rubick-menu-item {{ request()->routeIs('pengelola.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-home w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Dashboard</span>
                            </a>
                            <a href="{{ route('wisata.manage') }}" title="Kelola Wisata"
                               class="rubick-menu-item {{ request()->routeIs('wisata.manage', 'wisata.create', 'wisata.edit') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-map-marked-alt w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Kelola Wisata</span>
                            </a>
                            <a href="{{ route('pemesanan.index') }}" title="Data Pemesanan"
                               class="rubick-menu-item {{ request()->routeIs('pemesanan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-ticket-alt w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Data Pemesanan</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" title="Laporan Rekap"
                               class="rubick-menu-item {{ request()->routeIs('laporan.*') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-chart-bar w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Laporan Rekap</span>
                            </a>
                        @endrole

                        @role('petugas')
                            <a href="{{ route('petugas.dashboard') }}" title="Riwayat Verifikasi"
                               class="rubick-menu-item {{ request()->routeIs('petugas.dashboard') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-history w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Riwayat Verifikasi</span>
                            </a>
                            <a href="{{ route('petugas.checkin') }}" title="Check In Tiket"
                               class="rubick-menu-item {{ request()->routeIs('petugas.checkin') ? 'rubick-menu-active' : '' }}">
                                <i class="fas fa-qrcode w-5 text-center shrink-0"></i>
                                <span x-show="sidebarOpen">Check In Tiket</span>
                            </a>
                        @endrole

                        @unlessrole('petugas')
                            <div class="pt-2 mt-2 border-t border-white/10">
                                <a href="{{ route('wisata.index') }}" title="Halaman Utama"
                                   class="rubick-menu-item {{ request()->routeIs('wisata.index') ? 'rubick-menu-active' : '' }}">
                                    <i class="fas fa-globe w-5 text-center shrink-0"></i>
                                    <span x-show="sidebarOpen">Halaman Utama</span>
                                </a>
                            </div>
                        @endunlessrole
                    </nav>

                    <!-- Kartu Akun Glassmorphism di Bagian Bawah Sidebar -->
                    <div class="mt-6 pt-4 border-t border-white/10 shrink-0">
                        <div x-show="sidebarOpen"
                             style="backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);"
                             class="rounded-2xl bg-white/15 border border-white/25 p-3.5 shadow-lg space-y-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-white truncate drop-shadow-sm">{{ $user->name }}</p>
                                <p class="text-[11px] text-blue-100/90 truncate">{{ $user->email }}</p>
                            </div>
                            <div class="flex items-center gap-2 pt-1 border-t border-white/15">
                                <a href="{{ route('profile.edit') }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/20 hover:bg-white/30 text-white text-[11px] font-semibold transition">
                                    <i class="fas fa-user-cog text-[10px]"></i>
                                    <span>Kelola Akun</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                                    @csrf
                                    <button type="submit"
                                            title="Logout"
                                            class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl bg-rose-500/80 hover:bg-rose-600 text-white text-[11px] font-semibold transition shadow-sm">
                                        <i class="fas fa-sign-out-alt text-[10px]"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div x-show="!sidebarOpen" style="display: none;" class="flex flex-col items-center gap-2">
                            <a href="{{ route('profile.edit') }}" title="Kelola Akun"
                               class="w-10 h-10 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white flex items-center justify-center transition">
                                <i class="fas fa-user-cog text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" title="Logout"
                                        class="w-10 h-10 rounded-xl bg-rose-500/80 hover:bg-rose-600 text-white flex items-center justify-center transition">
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
                        <div class="flex items-center gap-3 text-sm text-slate-500">
                            <button type="button"
                                    @click="toggleSidebar()"
                                    class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-[#1C3FAA] hover:border-[#1C3FAA]/40 shadow-sm transition"
                                    title="Buka / Tutup Sidebar">
                                <i class="fas fa-angles-left transition-transform duration-300 ease-in-out"
                                   :class="sidebarOpen ? 'rotate-0' : 'rotate-180'"></i>
                            </button>
                        </div>

                        <div class="flex items-center space-x-3">
                            <x-notifikasi-bell />

                            <!-- Lencana Status Role Pengguna -->
                            <span class="px-3.5 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-blue-50 text-[#1C3FAA] border border-blue-200/80 shadow-sm">
                                {{ $user->getRoleNames()->first() ?? $user->role ?? 'Staff' }}
                            </span>
                        </div>
                    </header>

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <!-- MLAKU.IO PUBLIC TOURISM LAYOUT (TANPA TOPBAR; JUDUL RATA KIRI, SEMUA MENU RATA KANAN) -->
            <div class="flex flex-col min-h-screen">
                <!-- Main Navbar mlaku.io -->
                <nav x-data="{ mobileOpen: false }" class="bg-white shadow-sm sticky top-0 z-40 border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-20 items-center gap-4">
                            <!-- Judul Website Rata Kiri (Tanpa Icon) -->
                            <div class="flex items-center shrink-0">
                                <a href="{{ route('wisata.index') }}" class="font-brand text-3xl font-extrabold text-[#13357B] tracking-tight">
                                    mlaku.io
                                </a>
                            </div>

                            <!-- Menu-Menu Rata Kanan -->
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div id="travela-nav-links" class="hidden md:flex items-center space-x-1 text-sm font-semibold text-gray-700 font-brand">
                                    <a href="{{ route('wisata.index') }}#home" data-nav-section="home"
                                       class="travela-nav-link px-3.5 py-2 rounded-md transition {{ request()->routeIs('wisata.index') ? 'bg-[#13357B] text-white' : 'hover:text-[#13357B]' }}">
                                        Home
                                    </a>
                                    <a href="{{ route('wisata.index') }}#about" data-nav-section="about"
                                       class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-[#13357B]">
                                        Tentang Kami
                                    </a>
                                    <a href="{{ route('wisata.index') }}#services" data-nav-section="services"
                                       class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-[#13357B]">
                                        Layanan
                                    </a>
                                    <a href="{{ route('wisata.index') }}#destinasi" data-nav-section="destinasi"
                                       class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-[#13357B]">
                                        Destinasi
                                    </a>
                                    <a href="{{ route('wisata.index') }}#newsletter" data-nav-section="newsletter"
                                       class="travela-nav-link px-3.5 py-2 rounded-md transition hover:text-[#13357B]">
                                        Langganan
                                    </a>
                                </div>

                                @auth
                                    <x-notifikasi-bell />

                                    <!-- Dropdown Nama Username (Dashboard, Profil, Logout) -->
                                    <div class="relative hidden sm:block" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false">
                                        <button type="button"
                                                @click="userMenuOpen = !userMenuOpen"
                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 hover:bg-blue-50 text-[#13357B] border border-slate-200 text-xs font-bold font-brand transition">
                                            <i class="fas fa-user-circle text-sm"></i>
                                            <span class="max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                                            <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''"></i>
                                        </button>

                                        <div x-show="userMenuOpen" x-transition
                                             style="display: none;"
                                             class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
                                            <div class="px-4 py-3 bg-slate-50 border-b border-slate-100">
                                                <p class="text-xs font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                            </div>
                                            <div class="p-1.5 space-y-1">
                                                <a href="{{ route('dashboard') }}"
                                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#13357B] transition">
                                                    <i class="fas fa-home w-4 text-center"></i>
                                                    <span>Dashboard</span>
                                                </a>
                                                <a href="{{ route('profile.edit') }}"
                                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#13357B] transition">
                                                    <i class="fas fa-user-cog w-4 text-center"></i>
                                                    <span>Profil</span>
                                                </a>
                                                @role('wisatawan')
                                                    <a href="{{ route('pengajuan-pengelola.create') }}"
                                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#13357B] hover:bg-blue-50 transition">
                                                        <i class="fas fa-briefcase w-4 text-center"></i>
                                                        <span>Ajukan Pengelola</span>
                                                    </a>
                                                @endrole
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition text-left">
                                                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                                                        <span>Logout</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="hidden sm:flex items-center gap-2">
                                        <a href="{{ route('login') }}"
                                           class="px-5 py-2 rounded-full border border-[#13357B]/30 text-[#13357B] hover:bg-blue-50 text-xs font-bold transition font-brand uppercase tracking-wider">
                                            Login
                                        </a>
                                        <a href="{{ route('register') }}"
                                           class="px-5 py-2 rounded-full bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold shadow-md transition font-brand uppercase tracking-wider">
                                            Register
                                        </a>
                                    </div>
                                @endauth

                                <!-- Mobile Hamburger Button -->
                                <button type="button" @click="mobileOpen = !mobileOpen"
                                        class="md:hidden w-10 h-10 rounded-xl bg-slate-100 text-[#13357B] flex items-center justify-center hover:bg-blue-50 transition">
                                    <i class="fas" :class="mobileOpen ? 'fa-times' : 'fa-bars'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Dropdown Menu -->
                        <div x-show="mobileOpen" x-transition style="display: none;" class="md:hidden pb-4 pt-2 border-t border-gray-100 space-y-1 text-sm font-semibold font-brand">
                            <a href="{{ route('wisata.index') }}#home" data-smooth-scroll="home" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-[#13357B]">Home</a>
                            <a href="{{ route('wisata.index') }}#about" data-smooth-scroll="about" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-[#13357B]">Tentang Kami</a>
                            <a href="{{ route('wisata.index') }}#services" data-smooth-scroll="services" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-[#13357B]">Layanan</a>
                            <a href="{{ route('wisata.index') }}#destinasi" data-smooth-scroll="destinasi" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-[#13357B]">Destinasi</a>
                            <a href="{{ route('wisata.index') }}#newsletter" data-smooth-scroll="newsletter" @click="mobileOpen = false" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-[#13357B]">Langganan</a>
                            @auth
                                <div class="pt-2 mt-2 border-t border-gray-100">
                                    <div class="px-3 py-1.5 text-xs font-bold text-[#13357B]">
                                        <i class="fas fa-user-circle mr-1.5"></i> {{ auth()->user()->name }}
                                    </div>
                                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50">Dashboard</a>
                                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50">Profil</a>
                                    @role('wisatawan')
                                        <a href="{{ route('pengajuan-pengelola.create') }}" class="block px-3 py-2 rounded-lg text-[#13357B] hover:bg-blue-50">Ajukan Jadi Pengelola Wisata</a>
                                    @endrole
                                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50 font-bold">Logout</button>
                                    </form>
                                </div>
                            @else
                                <div class="flex gap-2 pt-2">
                                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 border border-[#13357B] text-[#13357B] text-xs font-bold rounded-full">Login</a>
                                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 bg-[#13357B] text-white text-xs font-bold rounded-full">Register</a>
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
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 pb-10 border-b border-white/10 text-sm">
                        <div class="space-y-3">
                            <h4 class="font-brand text-2xl font-extrabold text-white tracking-tight">mlaku.io</h4>
                            <p class="text-slate-300 text-xs leading-relaxed">
                                Platform pemesanan tiket wisata resmi di Indonesia untuk perjalanan yang praktis, aman, dan terverifikasi secara digital.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-brand text-base font-bold text-white mb-4">Navigasi</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('wisata.index') }}#home" data-smooth-scroll="home" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Beranda</a></li>
                                <li><a href="{{ route('wisata.index') }}#destinasi" data-smooth-scroll="destinasi" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Destinasi Populer</a></li>
                                <li><a href="{{ route('wisata.index') }}#about" data-smooth-scroll="about" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Tentang Kami</a></li>
                                <li><a href="{{ route('wisata.index') }}#services" data-smooth-scroll="services" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Layanan Kami</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-brand text-base font-bold text-white mb-4">Akun &amp; Bantuan</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                @auth
                                    <li><a href="{{ route('dashboard') }}" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Dashboard &amp; Tiket Saya</a></li>
                                    <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Pengaturan Profil</a></li>
                                @else
                                    <li><a href="{{ route('login') }}" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Login Akun</a></li>
                                    <li><a href="{{ route('register') }}" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Register Akun</a></li>
                                @endauth
                                <li><a href="{{ route('wisata.index') }}#newsletter" data-smooth-scroll="newsletter" class="hover:text-white transition inline-flex items-center"><i class="fas fa-angle-right mr-1.5 text-blue-400"></i> Langganan Promo</a></li>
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
            <!-- Widget Refund (Khusus Pengelola, Dengan Tombol X untuk Menutup Widget) -->
            @if ($refundCount > 0)
                <div x-data="{ show: !sessionStorage.getItem('dismissed_refund_widget_{{ $refundCount }}') }"
                     x-show="show"
                     x-transition
                     class="pointer-events-auto w-64 bg-white border border-blue-200 rounded-2xl shadow-2xl p-4 flex flex-col gap-2 relative">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#1C3FAA] uppercase font-brand tracking-wider">
                                Pengajuan Refund
                            </span>
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-[#1C3FAA] rounded-full">
                                {{ $refundCount }}
                            </span>
                        </div>
                        <button type="button"
                                @click="show = false; sessionStorage.setItem('dismissed_refund_widget_{{ $refundCount }}', '1')"
                                title="Tutup pengingat"
                                class="w-6 h-6 rounded-full bg-slate-100 hover:bg-rose-100 text-slate-500 hover:text-rose-600 flex items-center justify-center transition">
                            <i class="fas fa-times text-[11px]"></i>
                        </button>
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

            <!-- Widget Pending (Dengan Tombol X untuk Menutup Widget) -->
            @if ($pendingCount > 0)
                <div x-data="{ show: !sessionStorage.getItem('dismissed_pending_widget_{{ $pendingCount }}') }"
                     x-show="show"
                     x-transition
                     class="pointer-events-auto w-64 bg-white border border-blue-200 rounded-2xl shadow-2xl p-4 flex flex-col gap-2 relative">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#13357B] uppercase font-brand tracking-wider">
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
                       class="w-full text-center py-2 px-3 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition uppercase font-brand">
                        Bayar Sekarang
                    </a>
                </div>
            @endif
        </div>

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof AOS !== 'undefined') {
                    AOS.init({
                        once: true,
                        duration: 800,
                        offset: 50,
                    });
                }
            });
        </script>
    </body>
</html>
