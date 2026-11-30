<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Laporan Rekapitulasi Penjualan &amp; Destinasi</span>
    </x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Statistik Global -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-[#1C3FAA]">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Destinasi</p>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 font-brand mt-3">{{ $totalWisata }} Destinasi</p>
            </div>

            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Tiket Terjual</p>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 font-brand mt-3">{{ $totalTiket }} Tiket</p>
            </div>

            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Pendapatan</p>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 font-brand mt-3">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Rekap Per Kategori -->
        <div class="rubick-card overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 font-brand">
                    Rekapitulasi Penjualan Berdasarkan Kategori Wisata
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Hasil agregasi relasi tabel kategori, wisata, dan pemesanan secara realtime.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah Wisata</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Tiket Terjual</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rekapPerKategori as $rekap)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                    {{ $rekap->nama_kategori }}
                                </td>
                                <td class="px-6 py-4 text-sm text-center text-slate-600">
                                    {{ $rekap->total_wisata }}
                                </td>
                                <td class="px-6 py-4 text-sm text-center font-bold text-emerald-600">
                                    {{ $rekap->total_tiket_terjual }} Tiket
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-extrabold text-slate-800">
                                    Rp {{ number_format($rekap->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data untuk direkapitulasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
