<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Riwayat Tiket Terverifikasi Petugas</span>
    </x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-800 font-brand">Riwayat Check-In Pengunjung</h2>
                <p class="text-xs text-slate-500">Daftar tiket yang telah diverifikasi dan dikonfirmasi kedatangannya.</p>
            </div>
            <a href="{{ route('petugas.checkin') }}" class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider self-start">
                <i class="fas fa-qrcode mr-1.5"></i> Check In Tiket
            </a>
        </div>

        <!-- Form Filter Pencarian -->
        <div class="rubick-card p-6" data-aos="fade-up" data-aos-delay="50">
            <form action="{{ route('petugas.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}"
                           class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Bulan</label>
                    <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}"
                           class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Destinasi</label>
                    <select name="wisata_id" id="wisata_id"
                            class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <option value="">Semua Destinasi</option>
                        @foreach ($destinasis as $d)
                            <option value="{{ $d->id }}" {{ request('wisata_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                        Filter
                    </button>
                    <a href="{{ route('petugas.dashboard') }}" class="py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat -->
        <div class="rubick-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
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
                    <tbody class="divide-y divide-slate-100 text-sm bg-white">
                        @forelse ($riwayats as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 font-mono font-bold text-[#1C3FAA]">{{ $p->kode_tiket }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $p->wisata->nama ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $p->nama_pemesan ?? $p->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $p->tanggal_kunjungan->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-slate-900 font-medium">{{ $p->jumlah_tiket }} orang</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-teal-100 text-teal-800">
                                        {{ str_replace('_', ' ', $p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('petugas.show', $p) }}" class="text-[#1C3FAA] hover:underline font-bold text-xs uppercase tracking-wider">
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

            <div class="p-4 border-t border-slate-100">
                {{ $riwayats->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
