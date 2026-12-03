<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Laporan Rekapitulasi Penjualan &amp; Destinasi</span>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Laporan Rekap -->
        <div class="rubick-card p-6">
            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Bulan Kunjungan</label>
                    <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                           class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="kategori_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kategori Wisata</label>
                    <select name="kategori_id" id="kategori_id"
                            class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Destinasi Wisata</label>
                    <select name="wisata_id" id="wisata_id"
                            class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <option value="">Semua Destinasi</option>
                        @foreach ($destinasis as $d)
                            <option value="{{ $d->id }}" {{ (string) request('wisata_id') === (string) $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition font-brand">
                        Filter
                    </button>
                    <a href="{{ route('laporan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-[#1C3FAA]" data-aos="fade-up" data-aos-delay="0">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Destinasi</p>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-800 font-brand mt-3">{{ $totalWisata }} Destinasi</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-sky-500" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Tiket Terjual</p>
                    <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-sm"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-sky-600 font-brand mt-3">{{ $totalTiket }} Tiket</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-emerald-500" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Pendapatan</p>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-coins text-sm"></i>
                    </div>
                </div>
                <p class="text-xl font-extrabold text-emerald-600 font-brand mt-3">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-amber-500" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Refund Berhasil</p>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fas fa-undo-alt text-sm"></i>
                    </div>
                </div>
                <p class="text-xl font-extrabold text-slate-800 font-brand mt-3">{{ $totalRefundCount }} Transaksi</p>
                <p class="text-[11px] text-slate-500 mt-1">Nominal: Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Rekap Per Kategori -->
        <div class="rubick-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 font-brand">
                    Rekapitulasi Penjualan Berdasarkan Kategori Wisata
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Hasil agregasi transaksi terbayar (paid &amp; sudah digunakan) berdasarkan kategori wisata.</p>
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

        <!-- Tabel Rekap Per Destinasi Wisata -->
        <div class="rubick-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 font-brand">
                    Rekapitulasi Penjualan Per Destinasi Wisata
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan performa penjualan tiket dan refund masing-masing destinasi.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Destinasi</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                            @if (! $isPengelola)
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pengelola</th>
                            @endif
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Tiket Terjual</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Tiket Refund</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rekapPerWisata as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                    {{ $item->nama_wisata }}
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600">
                                    {{ $item->nama_kategori }}
                                </td>
                                @if (! $isPengelola)
                                    <td class="px-6 py-4 text-xs font-semibold text-slate-700">
                                        {{ $item->nama_pengelola }}
                                    </td>
                                @endif
                                <td class="px-6 py-4 text-sm text-center font-bold text-emerald-600">
                                    {{ $item->total_tiket_terjual }} Tiket
                                </td>
                                <td class="px-6 py-4 text-sm text-center font-semibold text-amber-600">
                                    {{ $item->total_tiket_refund }} Tiket
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-extrabold text-slate-800">
                                    Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isPengelola ? 5 : 6 }}" class="px-6 py-8 text-center text-slate-400">Belum ada destinasi wisata untuk direkapitulasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rincian Transaksi Pemasukan -->
        <div class="rubick-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 font-brand">Rincian Transaksi Tiket Terbayar</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mencakup seluruh transaksi tiket yang sudah dibayar (Paid &amp; Sudah Digunakan).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 self-start sm:self-auto">
                    Total: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Nominal</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rincianPemasukan as $trx)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                                    {{ ($trx->paid_at ?? $trx->created_at)->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-700">
                                    <span class="font-mono font-bold text-[#1C3FAA]">{{ $trx->kode_tiket }}</span>
                                    &mdash;
                                    <span class="font-bold text-slate-800">{{ $trx->wisata->nama ?? 'Destinasi Dihapus' }}</span>
                                    ({{ $trx->jumlah_tiket }} tiket oleh {{ $trx->nama_pemesan ?? $trx->user->name ?? '-' }})
                                    @if (! $isPengelola && $trx->wisata?->pengelola)
                                        <span class="block text-[11px] text-slate-500 mt-0.5">Pengelola: {{ $trx->wisata->pengelola->name }}</span>
                                    @endif
                                    @if ($trx->metode_pembayaran)
                                        <span class="block text-[11px] text-slate-400 mt-0.5">Metode: {{ $trx->metode_pembayaran }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-extrabold text-emerald-600 whitespace-nowrap">
                                    + Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $trx->status === 'sudah_digunakan' ? 'bg-teal-100 text-teal-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ $trx->status === 'sudah_digunakan' ? 'Sudah Digunakan' : 'Paid' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada transaksi pemasukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rincianPemasukan->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $rincianPemasukan->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
