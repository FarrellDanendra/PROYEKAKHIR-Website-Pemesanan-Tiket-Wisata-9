<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Kelola Destinasi Wisata</span>
    </x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-800 font-brand">Daftar Destinasi Wisata Anda</h2>
                <p class="text-xs text-slate-500">Kelola seluruh destinasi wisata milik Anda (tambah, ubah, atau hapus destinasi).</p>
            </div>
            <a href="{{ route('wisata.create') }}"
               class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition inline-flex items-center gap-2 self-start">
                <i class="fas fa-plus"></i> Tambah Wisata
            </a>
        </div>

        <!-- Pencarian Destinasi -->
        <div class="rubick-card p-5">
            <form action="{{ route('wisata.manage') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="cari" value="{{ request('cari') }}"
                       placeholder="Cari nama atau lokasi destinasi..."
                       class="flex-1 text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                <div class="flex gap-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Cari
                    </button>
                    @if (request()->filled('cari'))
                        <a href="{{ route('wisata.manage') }}"
                           class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Kelola Wisata -->
        <div class="rubick-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Destinasi</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Harga Tiket</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Pemesanan</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($wisatas as $w)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4">
                                    @php
                                        $gambarSrc = null;
                                        if ($w->gambar) {
                                            if (\Illuminate\Support\Str::startsWith($w->gambar, ['data:', 'http://', 'https://'])) {
                                                $gambarSrc = $w->gambar;
                                            } elseif (\Illuminate\Support\Str::startsWith(ltrim($w->gambar, '/'), 'storage/')) {
                                                $gambarSrc = asset(ltrim($w->gambar, '/'));
                                            } else {
                                                $gambarSrc = asset('storage/' . ltrim($w->gambar, '/'));
                                            }
                                        }
                                    @endphp
                                    <div class="flex items-center gap-3">
                                        @if ($gambarSrc)
                                            <img src="{{ $gambarSrc }}"
                                                 alt="{{ $w->nama }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                                 class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                            <div class="hidden w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('wisata.show', $w) }}" class="text-sm font-bold text-slate-800 hover:text-[#1C3FAA] transition block truncate">
                                                {{ $w->nama }}
                                            </a>
                                            <span class="text-xs text-slate-500 block truncate max-w-xs">{{ $w->lokasi }}</span>
                                            @if ($w->jam_operasional)
                                                <span class="text-[11px] text-slate-400 block mt-0.5"><i class="fas fa-clock mr-1"></i>{{ $w->jam_operasional }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-700 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-[#1C3FAA]">
                                        {{ $w->kategori->nama ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($w->harga_tiket, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $statusBadge = $w->statusOperasionalBadge();
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $statusBadge['class'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                    @if ($statusBadge['key'] === 'akan_buka' && $w->tanggal_buka)
                                        <span class="block text-[10px] font-semibold text-amber-700 mt-1">
                                            Mulai {{ $w->tanggal_buka->format('d M Y') }}
                                        </span>
                                    @elseif ($statusBadge['key'] === 'tutup_sementara' && $w->tanggal_tutup_mulai)
                                        <span class="block text-[10px] font-semibold text-rose-600 mt-1">
                                            s/d {{ ($w->tanggal_tutup_selesai ?? $w->tanggal_tutup_mulai)->format('d M Y') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-xs font-bold text-slate-700 whitespace-nowrap">
                                    {{ $w->pemesanans_count }}x
                                </td>
                                <td class="px-6 py-4 text-xs text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('wisata.show', $w) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                                        Lihat
                                    </a>
                                    <a href="{{ route('wisata.edit', $w) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('wisata.destroy', $w) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi wisata ini? Semua tiket paid/pending akan otomatis direfund.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                    Anda belum memiliki destinasi wisata. Klik <strong>Tambah Wisata</strong> untuk membuat destinasi baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($wisatas->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $wisatas->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
