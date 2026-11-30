<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Dashboard Administrator</span>
    </x-slot>

    @php
        $totalWisata = \App\Models\Wisata::count();
        $tiketTerbayar = \App\Models\Pemesanan::where('status', 'paid')->count();
        $refundMenunggu = \App\Models\Pemesanan::where('status', 'refund')->count();
        $totalPengguna = \App\Models\User::count();
        $totalPendapatan = \App\Models\Pemesanan::where('status', 'paid')->sum('total_harga');
        $recentOrders = \App\Models\Pemesanan::with(['user', 'wisata'])->latest()->take(5)->get();
        $recentUsers = \App\Models\User::latest()->take(4)->get();
    @endphp

    <div class="space-y-6">
        <!-- Welcome Alert Banner ala Rubick -->
        <div class="bg-[#1C3FAA] text-white px-5 py-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 shadow-sm">
            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <i class="fas fa-info-circle text-blue-200"></i>
                <span>Selamat datang di Panel Administrator <strong>Travela</strong>. Pantau transaksi, destinasi, dan pengguna secara real-time.</span>
            </div>
            <a href="{{ route('laporan.index') }}" class="text-xs font-bold underline text-blue-100 hover:text-white shrink-0">
                Lihat Laporan &rarr;
            </a>
        </div>

        <!-- General Report Section -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-800 font-brand">General Report</h2>
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-[#1C3FAA] flex items-center gap-1.5 hover:underline">
                    <i class="fas fa-sync-alt"></i> Reload Data
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                            <i class="fas fa-map-marked-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-[#1C3FAA]">
                            Aktif
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $totalWisata }}</div>
                        <div class="text-xs text-slate-500 mt-1">Total Destinasi Wisata</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fas fa-ticket-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                            Paid
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $tiketTerbayar }}</div>
                        <div class="text-xs text-slate-500 mt-1">Tiket Terbayar</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fas fa-undo-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                            Menunggu
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $refundMenunggu }}</div>
                        <div class="text-xs text-slate-500 mt-1">Pengajuan Refund</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fas fa-users text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-700">
                            Akun
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $totalPengguna }}</div>
                        <div class="text-xs text-slate-500 mt-1">Total Pengguna</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Promo & Summary Cards ala Rubick -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-6 bg-[#1C3FAA] text-white rounded-2xl p-6 shadow-md flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-xl font-bold font-brand">Kelola Sistem & Otoritas Penuh</h3>
                    <p class="text-xs sm:text-sm text-blue-100 mt-2 leading-relaxed max-w-md">
                        Pantau seluruh transaksi pemesanan tiket, verifikasi pengajuan refund, serta atur peran dan akses pengguna dalam satu dashboard terpadu.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-white text-[#1C3FAA] hover:bg-blue-50 text-xs font-bold rounded-lg shadow transition">
                            Kelola Pengguna
                        </a>
                        <a href="{{ route('wisata.create') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-600 text-white text-xs font-bold rounded-lg border border-white/20 transition">
                            + Tambah Wisata
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 rubick-card p-6 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendapatan Tiket</span>
                        <div class="text-3xl font-extrabold text-slate-800 font-brand mt-1">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Akumulasi dari seluruh tiket berstatus terbayar (paid).</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-3">
                    <a href="{{ route('pemesanan.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                        Semua Pemesanan
                    </a>
                    <a href="{{ route('kategori.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                        Kelola Kategori
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Grid: Recent Orders Table & Recent Users -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-slate-800 font-brand">Pemesanan Terbaru</h3>
                    <a href="{{ route('pemesanan.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Lihat Semua</a>
                </div>

                <div class="space-y-2.5">
                    @forelse ($recentOrders as $order)
                        <div class="rubick-card px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1C3FAA] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($order->user->name ?? 'U', 0, 2)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-800">{{ $order->wisata->nama ?? 'Destinasi' }}</div>
                                    <div class="text-xs text-slate-400">{{ $order->user->name ?? '-' }} &bull; {{ $order->jumlah_tiket }} Tiket</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-4">
                                <div class="text-right">
                                    <div class="text-xs font-bold text-slate-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $order->created_at->format('d M Y') }}</div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                                    {{ $order->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'refund' ? 'bg-purple-100 text-purple-700' : ($order->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600')) }}">
                                    {{ $order->status }}
                                </span>
                                <a href="{{ route('pemesanan.show', $order) }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="rubick-card p-6 text-center text-xs text-slate-400">
                            Belum ada data pemesanan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-slate-800 font-brand">Pengguna Terbaru</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-2.5">
                    @foreach ($recentUsers as $u)
                        <div class="rubick-card px-4 py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-[#1C3FAA] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-slate-800 truncate">{{ $u->name }}</div>
                                    <div class="text-[11px] text-slate-400 truncate">{{ $u->email }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600 shrink-0">
                                {{ $u->getRoleNames()->first() ?? $u->role }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
