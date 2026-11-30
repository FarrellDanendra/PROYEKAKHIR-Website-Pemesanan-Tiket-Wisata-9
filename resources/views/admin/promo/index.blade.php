<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Promo Tiket &amp; Subscriber Newsletter</span>
    </x-slot>

    <div class="space-y-6">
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Tambah Promo -->
            <div class="lg:col-span-5 rubick-card p-6" x-data="{ tipe: 'permanen' }">
                <h3 class="text-lg font-bold text-slate-800 font-brand mb-4">Buat Kupon / Promo Tiket</h3>
                <form action="{{ route('admin.promo.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="kode" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Kode Promo *</label>
                        <input type="text" name="kode" id="kode" required placeholder="Contoh: LIBURAN20"
                               class="w-full text-sm uppercase font-mono rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        @error('kode') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nama / Judul Promo *</label>
                        <input type="text" name="judul" id="judul" required placeholder="Diskon Akhir Pekan 20%"
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="diskon_persen" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Diskon (%) *</label>
                            <input type="number" name="diskon_persen" id="diskon_persen" min="1" max="100" required placeholder="20"
                                   class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        </div>
                        <div>
                            <label for="tipe_promo" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tipe Promo *</label>
                            <select name="tipe_promo" id="tipe_promo" x-model="tipe"
                                    class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                                <option value="permanen">Permanen</option>
                                <option value="sekali_pakai">Sekali Pakai</option>
                                <option value="batas_hari">Batas Hari</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="tipe === 'batas_hari'" x-transition style="display: none;">
                        <label for="berlaku_sampai" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Berlaku Sampai Tanggal *</label>
                        <input type="date" name="berlaku_sampai" id="berlaku_sampai" :required="tipe === 'batas_hari'"
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        @error('berlaku_sampai') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="wisata_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Berlaku Untuk Destinasi</label>
                        <select name="wisata_id" id="wisata_id"
                                class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                            <option value="">Semua Destinasi Wisata</option>
                            @foreach ($wisatas as $w)
                                <option value="{{ $w->id }}">{{ $w->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                        + Simpan Promo Tiket
                    </button>
                </form>
            </div>

            <!-- Daftar Promo -->
            <div class="lg:col-span-7 rubick-card p-6">
                <h3 class="text-lg font-bold text-slate-800 font-brand mb-4">Daftar Kupon Promo</h3>
                <div class="space-y-3">
                    @forelse ($promos as $promo)
                        @php
                            $statusLabel = $promo->statusLabel();
                            $statusClass = match ($statusLabel) {
                                'Masih Berlaku' => 'bg-emerald-100 text-emerald-700',
                                'Sudah Digunakan' => 'bg-amber-100 text-amber-700',
                                'Kadaluarsa' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-200 text-slate-600',
                            };
                            $tipeLabel = match ($promo->tipe_promo) {
                                'sekali_pakai' => 'Sekali Pakai',
                                'batas_hari' => 'Batas Hari',
                                default => 'Permanen',
                            };
                        @endphp
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-[#1C3FAA] text-white font-mono text-xs font-bold">{{ $promo->kode }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-[#1C3FAA]">-{{ $promo->diskon_persen }}%</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-200 text-slate-700">{{ $tipeLabel }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <div class="text-sm font-bold text-slate-800 mt-2">{{ $promo->judul }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $promo->wisata ? 'Khusus: ' . $promo->wisata->nama : 'Berlaku untuk semua destinasi' }}
                                    @if ($promo->tipe_promo === 'batas_hari' && $promo->berlaku_sampai)
                                        &bull; s/d {{ $promo->berlaku_sampai->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <form action="{{ route('admin.promo.toggle', $promo) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100">
                                        {{ $promo->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.promo.destroy', $promo) }}" method="POST" onsubmit="return confirm('Hapus promo ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada kupon promo tiket.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Daftar Subscriber & Kirim Promo -->
        <div class="rubick-card overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 font-brand">Daftar Email Subscriber &amp; Kirim Promo</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pilih kupon promo yang masih berlaku untuk dikirimkan ke notifikasi akun subscriber.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Email Subscriber</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Akun Terkait</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal Subscribe</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Kirim Promo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($subscribers as $sub)
                            <tr>
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">{{ $sub->email }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $sub->user->name ?? 'Belum Tertaut' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $sub->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-right">
                                    @php $validPromos = $promos->filter(fn ($p) => $p->statusLabel() === 'Masih Berlaku'); @endphp
                                    @if ($validPromos->count() > 0)
                                        <form action="{{ route('admin.promo.send') }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="subscriber_id" value="{{ $sub->id }}">
                                            <select name="promo_id" class="text-xs rounded-lg border-slate-300 bg-white text-slate-800">
                                                @foreach ($validPromos as $p)
                                                    <option value="{{ $p->id }}">{{ $p->kode }} (-{{ $p->diskon_persen }}%)</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-3.5 py-1.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold rounded-lg transition">
                                                Kirim Notifikasi
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Tidak ada promo yang masih berlaku</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada email yang berlangganan newsletter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
