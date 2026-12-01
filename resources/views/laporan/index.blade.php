<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Laporan Rekapitulasi Keuangan &amp; Destinasi</span>
    </x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Statistik Global & Keuangan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-[#1C3FAA]">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Destinasi</p>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-800 font-brand mt-3">{{ $totalWisata }} Destinasi</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-sky-500">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Tiket Terjual</p>
                    <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-sm"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-sky-600 font-brand mt-3">{{ $totalTiket }} Tiket</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Pemasukan</p>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-arrow-down text-sm"></i>
                    </div>
                </div>
                <p class="text-xl font-extrabold text-emerald-600 font-brand mt-3">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-rose-500">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Total Pengeluaran</p>
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i class="fas fa-arrow-up text-sm"></i>
                    </div>
                </div>
                <p class="text-xl font-extrabold text-rose-600 font-brand mt-3">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>

            <div class="rubick-card rubick-card-hover p-5 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-slate-400">Saldo Akhir</p>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fas fa-wallet text-sm"></i>
                    </div>
                </div>
                <p class="text-xl font-extrabold text-slate-800 font-brand mt-3">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-400 mt-1">Total Pemasukan - Total Pengeluaran</p>
            </div>
        </div>

        @if ($isPengelola)
            <div class="rubick-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-blue-50/60 border border-blue-100">
                <div>
                    <h4 class="text-sm font-bold text-slate-800 font-brand">Penarikan Saldo Pendapatan</h4>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Saldo tersedia yang dapat ditarik saat ini: <strong>Rp {{ number_format(max(0, $saldoAkhir), 0, ',', '.') }}</strong>
                    </p>
                </div>
                <a href="{{ route('pengelola.penarikan.index') }}"
                   class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-sm transition shrink-0 text-center">
                    <i class="fas fa-money-bill-wave mr-1.5"></i> Tarik Dana
                </a>
            </div>
        @endif

        <!-- Tabel Rekap Per Kategori -->
        <div class="rubick-card overflow-hidden">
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

        <!-- Rincian Pemasukan (Seluruh Pendapatan Transaksi) -->
        <div class="rubick-card overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 font-brand">Rincian Pemasukan (Pendapatan Transaksi Tiket)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mencakup seluruh transaksi tiket yang sudah dibayar (Paid &amp; Sudah Digunakan).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 self-start sm:self-auto">
                    Total: Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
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

        <!-- Rincian Pengeluaran (Seluruh Penarikan Dana oleh Pengelola) -->
        <div class="rubick-card overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 font-brand">Rincian Pengeluaran (Penarikan Dana Pengelola)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mencakup seluruh riwayat penarikan dana yang dilakukan oleh pengelola.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 self-start sm:self-auto">
                    Total: Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pengelola</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Nominal</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rincianPengeluaran as $wd)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                                    {{ $wd->tanggal_penarikan->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-800 whitespace-nowrap">
                                    {{ $wd->user->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-700">
                                    <span class="font-mono font-bold text-[#1C3FAA]">{{ $wd->kode_penarikan }}</span>
                                    &mdash;
                                    <span class="font-semibold text-slate-800">{{ $wd->keterangan ?? 'Penarikan saldo pendapatan' }}</span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">{{ $wd->metode_tujuan }} ({{ $wd->nomor_rekening }})</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-extrabold text-rose-600 whitespace-nowrap">
                                    - Rp {{ number_format($wd->nominal, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                        {{ ucfirst($wd->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada riwayat penarikan dana oleh pengelola.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rincianPengeluaran->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $rincianPengeluaran->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
