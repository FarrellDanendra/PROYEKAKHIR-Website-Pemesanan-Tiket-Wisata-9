<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" data-aos="fade-up">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-[#13357B] font-brand">Dashboard Wisatawan</span>
                    <h2 class="font-brand font-extrabold text-2xl sm:text-3xl text-gray-900 leading-tight">
                        Pesanan &amp; Tiket Saya
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Halo, <strong>{{ Auth::user()->name }}</strong>! Kelola riwayat pemesanan, pembayaran, invoice PDF, dan pengajuan refund tiket Anda di sini.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('pengajuan-pengelola.create') }}"
                       class="px-5 py-2.5 bg-white border border-[#13357B]/30 hover:bg-blue-50 text-[#13357B] text-xs font-bold uppercase tracking-wider rounded-full shadow-sm transition font-brand">
                        <i class="fas fa-briefcase mr-1"></i> Ajukan Jadi Pengelola Wisata
                    </a>
                    <a href="{{ route('wisata.index') }}#destinasi"
                       class="px-5 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow transition font-brand">
                        + Pesan Tiket Baru
                    </a>
                </div>
            </div>

            @php
                $pengajuanSaya = Auth::user()->latestPengajuanPengelola;
            @endphp
            @if ($pengajuanSaya && ($pengajuanSaya->isMenunggu() || $pengajuanSaya->isDitolak()))
                <div class="rounded-2xl border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $pengajuanSaya->isMenunggu() ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
                    <div class="text-xs sm:text-sm space-y-0.5">
                        <div class="font-bold">
                            Status Pengajuan Pengelola Wisata ({{ $pengajuanSaya->nama_usaha }}):
                            <span class="uppercase">{{ $pengajuanSaya->statusLabel() }}</span>
                        </div>
                        @if ($pengajuanSaya->isDitolak() && $pengajuanSaya->catatan_admin)
                            <p class="text-xs text-rose-700">Alasan penolakan: {{ $pengajuanSaya->catatan_admin }}</p>
                        @elseif ($pengajuanSaya->isMenunggu())
                            <p class="text-xs text-amber-700">Pengajuan Anda sedang diperiksa oleh admin.</p>
                        @endif
                    </div>
                    <a href="{{ route('pengajuan-pengelola.create') }}"
                       class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider shrink-0 {{ $pengajuanSaya->isMenunggu() ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-rose-600 hover:bg-rose-700 text-white' }}">
                        {{ $pengajuanSaya->isDitolak() ? 'Perbaiki & Ajukan Ulang' : 'Lihat Status' }}
                    </a>
                </div>
            @endif

            <!-- Form Filter Pencarian -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                <form action="{{ route('wisatawan.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}"
                               class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-[#13357B] focus:ring-[#13357B]">
                    </div>

                    <div>
                        <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Bulan</label>
                        <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                               class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-[#13357B] focus:ring-[#13357B]">
                    </div>

                    <div>
                        <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Destinasi</label>
                        <select name="wisata_id" id="wisata_id"
                                class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-[#13357B] focus:ring-[#13357B]">
                            <option value="">Semua Destinasi</option>
                            @foreach ($destinasis as $d)
                                <option value="{{ $d->id }}" {{ request('wisata_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 px-5 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow transition font-brand">
                            Cari
                        </button>
                        <a href="{{ route('wisatawan.dashboard') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-full transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Pemesanan Saya -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 overflow-x-auto" data-aos="fade-up" data-aos-delay="150">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kode Tiket</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Destinasi</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pemesan</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah &amp; Total</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($pemesanans as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 font-mono font-bold text-sm text-[#13357B]">{{ $p->kode_tiket }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $p->wisata->nama ?? 'Wisata Dihapus' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->nama_pemesan ?? $p->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->tanggal_kunjungan->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $p->jumlah_tiket }} tiket <br>
                                    <span class="text-xs font-bold text-emerald-600">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @php
                                        $badgeMap = [
                                            'pending' => ['bg-amber-100 text-amber-800', 'Pending'],
                                            'proses' => ['bg-sky-100 text-sky-800', 'Proses'],
                                            'paid' => ['bg-emerald-100 text-emerald-800', 'Paid'],
                                            'refund' => ['bg-purple-100 text-purple-800', 'Pengajuan Refund'],
                                            'refund_berhasil' => ['bg-blue-100 text-blue-800', 'Refund Berhasil'],
                                            'sudah_digunakan' => ['bg-teal-100 text-teal-800', 'Sudah Digunakan'],
                                            'kadaluarsa' => ['bg-rose-100 text-rose-800', 'Kadaluarsa'],
                                        ];
                                        [$badgeClass, $badgeLabel] = $badgeMap[$p->status] ?? ['bg-gray-100 text-gray-800', ucfirst($p->status)];
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-bold rounded-full {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('pemesanan.show', $p) }}" class="text-[#13357B] hover:underline font-bold">Detail</a>

                                    @if ($p->isPendingActive())
                                        <a href="{{ route('pemesanan.pay', $p) }}" class="inline-block px-3 py-1 bg-[#13357B] hover:bg-blue-900 text-white rounded-full font-semibold">
                                            Bayar
                                        </a>
                                    @elseif (in_array($p->status, ['paid', 'sudah_digunakan'], true))
                                        <a href="{{ route('pemesanan.invoice', $p) }}" class="inline-block px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-semibold">
                                            Invoice
                                        </a>

                                        @if ($p->isRefundable())
                                            <a href="{{ route('pemesanan.refund.form', $p) }}" class="inline-block px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-full font-semibold">
                                                Refund
                                            </a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                    Belum ada riwayat pemesanan tiket. Yuk jelajahi destinasi wisata sekarang!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $pemesanans->links() }}</div>
        </div>
    </div>
</x-app-layout>
