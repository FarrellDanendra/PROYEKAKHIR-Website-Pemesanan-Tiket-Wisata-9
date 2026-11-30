<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Detail Kode Pemesanan: {{ $pemesanan->kode_tiket }}</span>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="rubick-card p-6 md:p-8 space-y-6">
            <!-- Header Kode Tiket & Status -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-5">
                <div>
                    <p class="text-[11px] text-slate-400 uppercase font-bold tracking-wider">Kode Tiket</p>
                    <h3 class="text-2xl font-mono font-extrabold text-[#1C3FAA] mt-0.5">{{ $pemesanan->kode_tiket }}</h3>
                </div>
                <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-100 text-teal-800 self-start sm:self-center">
                    {{ str_replace('_', ' ', $pemesanan->status) }}
                </span>
            </div>

            <!-- Grid Informasi Terstruktur -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Destinasi Wisata</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->wisata->nama ?? '-' }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Tanggal Kunjungan</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->tanggal_kunjungan->format('d F Y') }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Nama Pelanggan</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->nama_pemesan ?? $pemesanan->user->name ?? '-' }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Email &amp; Telepon</p>
                    <p class="font-bold text-slate-800 mt-1 break-all">{{ $pemesanan->email_pemesan ?? $pemesanan->user->email ?? '-' }} &bull; {{ $pemesanan->no_telepon ?? '-' }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Alamat</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->alamat ?? '-' }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
                    <p class="text-[11px] uppercase font-bold text-emerald-600 tracking-wider">Jumlah &amp; Total Bayar</p>
                    <p class="font-extrabold text-emerald-700 mt-1">{{ $pemesanan->jumlah_tiket }} Tiket (Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }})</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Dikonfirmasi Pada</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->used_at ? $pemesanan->used_at->format('d M Y H:i:s') : '-' }}</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] uppercase font-bold text-slate-400 tracking-wider">Petugas Konfirmasi</p>
                    <p class="font-bold text-slate-800 mt-1">{{ $pemesanan->petugas->name ?? '-' }}</p>
                </div>
            </div>

            <!-- Footer Tombol -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 pt-5 border-t border-slate-100">
                <a href="{{ route('petugas.checkin') }}" class="w-full sm:w-auto text-center px-6 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition font-brand">
                    Kembali ke Input Kode
                </a>
                <a href="{{ route('petugas.dashboard') }}" class="text-xs font-bold text-[#1C3FAA] hover:underline">
                    Buka Riwayat Tiket &rarr;
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
