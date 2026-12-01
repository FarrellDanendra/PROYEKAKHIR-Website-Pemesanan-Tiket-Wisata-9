<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Data Pemesanan Masuk Wisata Anda</span>
    </x-slot>

    <div class="space-y-6">
        <div>
            <h2 class="font-brand font-bold text-xl text-slate-800">
                Daftar Pemesanan Wisata Anda
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Verifikasi bukti pembayaran yang diunggah wisatawan dan pantau riwayat transaksi tiket destinasi Anda.</p>
        </div>

        <!-- Form Filter Pencarian -->
        <div class="rubick-card p-6">
            <form action="{{ route('pemesanan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}"
                           class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Bulan</label>
                    <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                           class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Destinasi</label>
                    <select name="wisata_id" id="wisata_id"
                            class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <option value="">Semua Destinasi</option>
                        @foreach ($destinasis as $d)
                            <option value="{{ $d->id }}" {{ request('wisata_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition font-brand">
                        Cari
                    </button>
                    <a href="{{ route('pemesanan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Pemesanan -->
        <div class="rubick-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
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
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pemesanans as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 font-mono font-bold text-sm text-[#1C3FAA]">{{ $p->kode_tiket }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $p->wisata->nama ?? 'Wisata Dihapus' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $p->nama_pemesan ?? $p->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $p->tanggal_kunjungan->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">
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
                                <td class="px-6 py-4 text-xs text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('pemesanan.show', $p) }}"
                                       class="inline-block px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-[#1C3FAA] font-bold transition">
                                        Detail
                                    </a>

                                    @if ($p->status === 'proses')
                                        <form action="{{ route('pemesanan.payment.decision', $p) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="setujui">
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-bold transition">
                                                Setuju
                                            </button>
                                        </form>

                                        <form action="{{ route('pemesanan.payment.decision', $p) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="tolak">
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-full font-bold transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif (in_array($p->status, ['paid', 'sudah_digunakan'], true))
                                        <a href="{{ route('pemesanan.invoice', $p) }}"
                                           class="inline-block px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-bold transition">
                                            Invoice
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">Belum ada riwayat pemesanan tiket pada destinasi Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemesanans->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $pemesanans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
