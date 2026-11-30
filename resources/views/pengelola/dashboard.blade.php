<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Dashboard Pengelola Wisata</span>
    </x-slot>

    @php
        $myWisataIds = \App\Models\Wisata::where('user_id', auth()->id())->pluck('id');
        $totalWisata = $myWisataIds->count();
        $tiketTerjual = \App\Models\Pemesanan::whereIn('wisata_id', $myWisataIds)->where('status', 'paid')->count();
        $refundMenunggu = \App\Models\Pemesanan::whereIn('wisata_id', $myWisataIds)->where('status', 'refund')->count();
        $totalPendapatan = \App\Models\Pemesanan::whereIn('wisata_id', $myWisataIds)->where('status', 'paid')->sum('total_harga');
        $recentOrders = \App\Models\Pemesanan::with(['user', 'wisata'])->whereIn('wisata_id', $myWisataIds)->latest()->take(5)->get();
    @endphp

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="bg-[#1C3FAA] text-white px-5 py-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 shadow-sm">
            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <i class="fas fa-store text-blue-200"></i>
                <span>Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Kelola destinasi dan pesanan tiket wisata Anda di sini.</span>
            </div>
            <a href="{{ route('wisata.create') }}" class="text-xs font-bold underline text-blue-100 hover:text-white shrink-0">
                + Tambah Wisata Baru
            </a>
        </div>

        <!-- General Report -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-800 font-brand">Ringkasan Pengelolaan</h2>
                <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Lihat Laporan &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-[#1C3FAA]">Aktif</span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $totalWisata }}</div>
                        <div class="text-xs text-slate-500 mt-1">Destinasi Kelolaan Anda</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fas fa-ticket-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Paid</span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $tiketTerjual }}</div>
                        <div class="text-xs text-slate-500 mt-1">Tiket Terjual</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i class="fas fa-undo-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 text-purple-700">Menunggu</span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $refundMenunggu }}</div>
                        <div class="text-xs text-slate-500 mt-1">Pengajuan Refund Masuk</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fas fa-wallet text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Pendapatan</span>
                    </div>
                    <div class="mt-5">
                        <div class="text-xl font-extrabold text-slate-800 font-brand">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        <div class="text-xs text-slate-500 mt-1">Total Pendapatan Paid</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Action & Recent Orders -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-[#1C3FAA] text-white rounded-2xl p-6 shadow-md flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-bold font-brand">Aksi Cepat Pengelolaan</h3>
                    <p class="text-xs sm:text-sm text-blue-100 mt-2 leading-relaxed">
                        Kelola informasi operasional destinasi wisata Anda, pantau pemesanan masuk dari wisatawan secara real-time, dan proses pengajuan refund.
                    </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('wisata.create') }}" class="px-4 py-2.5 bg-white text-[#1C3FAA] hover:bg-blue-50 text-xs font-bold rounded-lg shadow transition">
                        + Tambah Wisata
                    </a>
                    <a href="{{ route('pemesanan.index') }}" class="px-4 py-2.5 bg-blue-700 hover:bg-blue-600 text-white text-xs font-bold rounded-lg border border-white/20 transition">
                        Pesanan Masuk
                    </a>
                    <a href="{{ route('laporan.index') }}" class="px-4 py-2.5 bg-blue-800 hover:bg-blue-700 text-white text-xs font-bold rounded-lg border border-white/20 transition">
                        Laporan
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-slate-800 font-brand">Pesanan Masuk Terbaru</h3>
                    <a href="{{ route('pemesanan.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-2.5">
                    @forelse ($recentOrders as $order)
                        <div class="rubick-card px-5 py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1C3FAA] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($order->user->name ?? 'W', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-800 truncate">{{ $order->wisata->nama ?? '-' }}</div>
                                    <div class="text-xs text-slate-400">{{ $order->user->name ?? '-' }} &bull; {{ $order->jumlah_tiket }} Tiket</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                                    {{ $order->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'refund' ? 'bg-purple-100 text-purple-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $order->status }}
                                </span>
                                <a href="{{ route('pemesanan.show', $order) }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Detail</a>
                            </div>
                        </div>
                    @empty
                        <div class="rubick-card p-6 text-center text-xs text-slate-400">
                            Belum ada pesanan masuk untuk destinasi Anda.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
