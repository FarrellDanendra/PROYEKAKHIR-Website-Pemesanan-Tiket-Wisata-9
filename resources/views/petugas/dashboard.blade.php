<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-brand font-bold text-xl text-slate-800 leading-tight">
                Riwayat Tiket Terverifikasi Petugas
            </h2>
            <a href="{{ route('petugas.checkin') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                Check In Tiket
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Form Filter Pencarian Metis Style -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <form action="{{ route('petugas.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}"
                           class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Bulan</label>
                    <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                           class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Destinasi</label>
                    <select name="wisata_id" id="wisata_id"
                            class="w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Destinasi</option>
                        @foreach ($destinasis as $d)
                            <option value="{{ $d->id }}" {{ request('wisata_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                        Cari
                    </button>
                    <a href="{{ route('petugas.dashboard') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat Metis Style -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5 text-left">Kode Tiket</th>
                            <th class="px-6 py-3.5 text-left">Destinasi</th>
                            <th class="px-6 py-3.5 text-left">Nama Pemesan</th>
                            <th class="px-6 py-3.5 text-left">Tanggal Kunjungan</th>
                            <th class="px-6 py-3.5 text-left">Jumlah Tiket</th>
                            <th class="px-6 py-3.5 text-left">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($pemesanans as $p)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-mono font-bold text-blue-600">{{ $p->kode_tiket }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $p->wisata->nama ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $p->nama_pemesan ?? $p->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $p->tanggal_kunjungan->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-slate-900 font-medium">{{ $p->jumlah_tiket }} orang</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full {{ $p->status === 'sudah_digunakan' ? 'bg-teal-100 text-teal-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ str_replace('_', ' ', $p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('petugas.show', $p) }}" class="text-blue-600 hover:underline font-bold text-xs uppercase tracking-wider">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada riwayat tiket terverifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $pemesanans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>