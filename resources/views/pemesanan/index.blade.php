<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-travela-navy font-brand">Riwayat &amp; Tiket</span>
                    <h2 class="font-brand font-extrabold text-2xl sm:text-3xl text-gray-900 leading-tight">
                        {{ __('Daftar Pemesanan Tiket') }}
                    </h2>
                </div>

                @hasanyrole('admin|pengelola')
                    <div class="inline-flex rounded-full shadow-sm bg-white p-1 border border-gray-200" role="group">
                        <a href="{{ route('pemesanan.index', ['tab' => 'kelola']) }}"
                           class="px-5 py-2 text-xs font-bold rounded-full transition {{ ($tab ?? 'kelola') === 'kelola' ? 'bg-travela-navy text-white shadow' : 'text-gray-600 hover:text-travela-navy' }}">
                            {{ auth()->user()->hasRole('admin') ? 'Semua Pesanan Sistem' : 'Pesanan Masuk Wisata Saya' }}
                        </a>
                        <a href="{{ route('pemesanan.index', ['tab' => 'saya']) }}"
                           class="px-5 py-2 text-xs font-bold rounded-full transition {{ ($tab ?? '') === 'saya' ? 'bg-travela-navy text-white shadow' : 'text-gray-600 hover:text-travela-navy' }}">
                            Tiket Pribadi Saya
                        </a>
                    </div>
                @endhasanyrole
            </div>

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                    <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-xl shadow-sm">
                    <p class="text-sm font-semibold text-rose-800">{{ session('error') }}</p>
                </div>
            @endif
            @if (session('info'))
                <div class="p-4 bg-blue-50 border-l-4 border-travela-navy rounded-xl shadow-sm">
                    <p class="text-sm font-semibold text-travela-navy">{{ session('info') }}</p>
                </div>
            @endif

            <!-- Form Filter Pencarian -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6">
                <form action="{{ route('pemesanan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <input type="hidden" name="tab" value="{{ $tab ?? 'kelola' }}">

                    <div>
                        <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}"
                               class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-travela-navy focus:ring-travela-navy">
                    </div>

                    <div>
                        <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Bulan</label>
                        <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                               class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-travela-navy focus:ring-travela-navy">
                    </div>

                    <div>
                        <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500">Destinasi</label>
                        <select name="wisata_id" id="wisata_id"
                                class="mt-1.5 block w-full text-sm rounded-xl border-gray-300 bg-white text-gray-800 focus:border-travela-navy focus:ring-travela-navy">
                            <option value="">Semua Destinasi</option>
                            @foreach ($destinasis as $d)
                                <option value="{{ $d->id }}" {{ request('wisata_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 px-5 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow transition font-brand">
                            Cari
                        </button>
                        <a href="{{ route('pemesanan.index', ['tab' => $tab ?? 'kelola']) }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-full transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Pemesanan -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 overflow-x-auto">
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
                                <td class="px-6 py-4 font-mono font-bold text-sm text-travela-navy">{{ $p->kode_tiket }}</td>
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
                                    <a href="{{ route('pemesanan.show', $p) }}" class="text-travela-navy hover:underline font-bold">Detail</a>

                                    @if ($p->isPendingActive() && $p->user_id === auth()->id())
                                        <a href="{{ route('pemesanan.pay', $p) }}" class="inline-block px-3 py-1 bg-travela-navy hover:bg-blue-900 text-white rounded-full font-semibold">
                                            Bayar
                                        </a>
                                    @endif

                                    @if ($p->status === 'paid')
                                        <a href="{{ route('pemesanan.invoice', $p) }}" class="inline-block px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-semibold">
                                            Invoice
                                        </a>

                                        @if ($p->isRefundable() && $p->user_id === auth()->id())
                                            <a href="{{ route('pemesanan.refund.form', $p) }}" class="inline-block px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-full font-semibold">
                                                Refund
                                            </a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada riwayat pemesanan tiket pada daftar ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $pemesanans->links() }}</div>
        </div>
    </div>
</x-app-layout>
