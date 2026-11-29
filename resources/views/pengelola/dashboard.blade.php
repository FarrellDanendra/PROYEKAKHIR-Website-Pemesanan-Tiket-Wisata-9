<x-app-layout>
    <x-slot name="header">
        <h2 class="font-brand font-bold text-xl text-slate-800 leading-tight">
            Dashboard Pengelola Wisata
        </h2>
    </x-slot>

    <div class="space-y-6">
        @php
            $myWisataIds = \App\Models\Wisata::where('user_id', auth()->id())->pluck('id');
            $totalWisata = $myWisataIds->count();
            $tiketTerjual = \App\Models\Pemesanan::whereIn('wisata_id', $myWisataIds)->where('status', 'paid')->count();
            $refundMenunggu = \App\Models\Pemesanan::whereIn('wisata_id', $myWisataIds)->where('status', 'refund')->count();
        @endphp

        <!-- Kartu Metrik Metis -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Destinasi Kelolaan Anda</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900 font-brand">{{ $totalWisata }}</span>
                    <span class="text-xs font-semibold text-blue-600">Destinasi Aktif</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tiket Terjual (Paid)</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-emerald-600 font-brand">{{ $tiketTerjual }}</span>
                    <span class="text-xs font-semibold text-emerald-600">Pengunjung</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengajuan Refund Masuk</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-purple-600 font-brand">{{ $refundMenunggu }}</span>
                    <span class="text-xs font-semibold text-purple-600">Perlu Diproses</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 font-brand">Aksi Cepat Pengelolaan</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Kelola informasi operasional destinasi wisata Anda, pantau pemesanan masuk dari wisatawan secara real-time, dan tentukan keputusan pengembalian dana tiket.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('wisata.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                    Tambah Wisata Baru
                </a>
                <a href="{{ route('pemesanan.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                    Pesanan Masuk Wisata
                </a>
                <a href="{{ route('laporan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition font-brand uppercase tracking-wider border border-slate-300">
                    Laporan Pendapatan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>