<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Card Container Utama -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Banner Foto Besar (Tanpa Label Kategori & Tanpa Label Buka/Tutup) -->
            <div class="relative w-full h-80 sm:h-96 bg-slate-100 overflow-hidden">
                @if ($wisata->gambar)
                    <img src="{{ asset('storage/' . $wisata->gambar) }}" alt="{{ $wisata->nama }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 bg-slate-100">
                        <span class="text-sm font-medium">Foto Destinasi Belum Tersedia</span>
                    </div>
                @endif
            </div>

            <div class="p-8 sm:p-10 space-y-8">
                <!-- Info Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
                    <div>
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 font-brand">
                            {{ $wisata->nama }}
                        </h1>
                        <p class="text-sm text-gray-500 mt-1 font-medium">
                            Lokasi: {{ $wisata->lokasi }} &bull; Dikelola oleh: {{ $wisata->pengelola->name ?? 'Pengelola' }}
                        </p>
                        @if ($wisata->jam_operasional)
                            <p class="text-xs text-[#13357B] mt-1 font-semibold">
                                <i class="fas fa-clock mr-1"></i> Jam Operasional: {{ $wisata->jam_operasional }}
                            </p>
                        @endif
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block">Harga Tiket Masuk</span>
                        <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-brand">
                            Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-500 block font-normal">/ orang</span>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 font-brand mb-2">Deskripsi Destinasi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                        {{ $wisata->deskripsi }}
                    </p>
                </div>

                <!-- Fasilitas -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 font-brand mb-3">Fasilitas yang Tersedia</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($wisata->fasilitas as $f)
                            <span class="px-4 py-2 bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl">
                                {{ $f->nama }}
                            </span>
                        @empty
                            <span class="text-xs text-gray-400">Belum ada fasilitas terdaftar.</span>
                        @endforelse
                    </div>
                </div>

                <!-- Form Pemesanan Tiket (Hanya Tampil untuk Wisatawan atau Pengunjung Belum Login) -->
                @if (! auth()->check() || auth()->user()->hasRole('wisatawan'))
                    <div class="bg-slate-50 rounded-2xl p-6 sm:p-8 border border-slate-200"
                         x-data="{
                            selectedDate: '{{ $tanggalTersedia[0]['value'] ?? date('Y-m-d') }}',
                            jumlahTiket: 1,
                            harga: {{ (int) $wisata->harga_tiket }}
                         }">
                        <h3 class="text-xl font-bold text-gray-900 font-brand mb-4">
                            Pemesanan Tiket Online
                        </h3>

                        <form action="{{ route('pemesanan.checkout') }}" method="GET" class="space-y-6">
                            <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                            <input type="hidden" name="tanggal_kunjungan" :value="selectedDate">

                            <!-- Tombol Cepat Tanggal -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-2">
                                    Pilih Tanggal Kunjungan Bulan Ini
                                </label>
                                <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-7 gap-2.5">
                                    @foreach ($tanggalTersedia as $tgl)
                                        @if ($tgl['is_tutup'])
                                            <div class="p-3 rounded-2xl border border-rose-200 bg-rose-50 text-rose-400 text-center flex flex-col items-center cursor-not-allowed opacity-60">
                                                <span class="text-[10px] font-medium">{{ $tgl['hari'] }}</span>
                                                <span class="text-lg font-extrabold my-0.5 line-through">{{ $tgl['angka'] }}</span>
                                                <span class="text-[9px] uppercase font-bold text-rose-600">Tutup</span>
                                            </div>
                                        @else
                                            <button type="button"
                                                    @click="selectedDate = '{{ $tgl['value'] }}'"
                                                    :class="selectedDate === '{{ $tgl['value'] }}'
                                                        ? 'bg-blue-700 text-white border-blue-700 shadow-md ring-2 ring-blue-300'
                                                        : 'bg-white text-gray-800 border-gray-200 hover:border-blue-400'"
                                                    class="p-3 rounded-2xl border text-center transition cursor-pointer flex flex-col items-center">
                                                <span class="text-[10px] font-medium opacity-80">{{ $tgl['hari'] }}</span>
                                                <span class="text-lg font-extrabold my-0.5">{{ $tgl['angka'] }}</span>
                                                <span class="text-[10px] font-semibold uppercase">{{ $tgl['bulan'] }}</span>
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- Kotak Kalender Bebas -->
                            <div class="bg-white p-4 rounded-xl border border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <label for="custom_date" class="block text-xs font-bold uppercase tracking-wider text-gray-700">
                                        Pilih Tanggal Bebas atau Bulan Depan
                                    </label>
                                    <p class="text-xs text-gray-500">Gunakan kotak tanggal untuk memesan di luar tanggal di atas:</p>
                                </div>
                                <input type="date" id="custom_date" min="{{ date('Y-m-d') }}" x-model="selectedDate"
                                       class="rounded-xl border-gray-300 text-sm focus:ring-blue-600 focus:border-blue-600">
                            </div>

                            <!-- Ringkasan & Submit -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-slate-200">
                                <div class="flex items-center gap-6">
                                    <div>
                                        <label for="jumlah_tiket" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                            Jumlah Tiket
                                        </label>
                                        <input type="number" name="jumlah_tiket" id="jumlah_tiket" min="1" max="20" x-model.number="jumlahTiket"
                                               class="w-24 rounded-xl border-gray-300 text-sm font-bold">
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Tanggal Terpilih</span>
                                        <span class="text-sm font-bold text-gray-800" x-text="selectedDate"></span>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Total Biaya</span>
                                        <span class="text-xl font-black text-emerald-600 font-brand" x-text="'Rp ' + (harga * (jumlahTiket || 1)).toLocaleString('id-ID')"></span>
                                    </div>
                                </div>

                                @if ($wisata->status_buka)
                                    <button type="submit"
                                            class="py-3 px-8 bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm rounded-full shadow-lg transition font-brand uppercase tracking-wider">
                                        Pesan Sekarang
                                    </button>
                                @else
                                    <span class="px-5 py-2.5 bg-rose-100 text-rose-700 text-xs font-bold rounded-full uppercase tracking-wider">
                                        Destinasi Sedang Tutup
                                    </span>
                                @endif
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Testimoni & Rating Pengunjung -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 sm:p-10 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <div>
                        <span class="text-xs uppercase font-bold tracking-widest text-[#13357B] font-brand">Ulasan Pengunjung</span>
                        <h3 class="text-2xl font-extrabold text-gray-900 font-brand">Testimoni &amp; Rating Wisata</h3>
                    </div>
                    @if ($wisata->testimonis->count() > 0)
                        <div class="flex items-center gap-2 bg-blue-50 px-4 py-2 rounded-full">
                            <i class="fas fa-star text-amber-400"></i>
                            <span class="font-bold text-[#13357B] text-sm">{{ number_format($wisata->testimonis->avg('rating'), 1) }} / 5.0</span>
                            <span class="text-xs text-gray-500">({{ $wisata->testimonis->count() }} ulasan)</span>
                        </div>
                    @endif
                </div>

                @auth
                    @role('wisatawan')
                        <form action="{{ route('wisata.testimoni.store', $wisata) }}" method="POST" enctype="multipart/form-data" class="bg-slate-50 rounded-2xl p-6 border border-slate-200 space-y-4">
                            @csrf
                            <h4 class="font-bold text-gray-900 font-brand text-base">Bagikan Pengalaman Anda</h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="rating" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">
                                        Rating Bintang (0.5 - 5.0) *
                                    </label>
                                    <select name="rating" id="rating" required class="w-full rounded-xl border-gray-300 bg-white text-sm font-semibold text-gray-800 focus:border-[#13357B] focus:ring-[#13357B]">
                                        <option value="5">5.0 - Luar Biasa</option>
                                        <option value="4.5">4.5 - Sangat Bagus</option>
                                        <option value="4">4.0 - Bagus</option>
                                        <option value="3.5">3.5 - Cukup Bagus</option>
                                        <option value="3">3.0 - Cukup</option>
                                        <option value="2.5">2.5 - Kurang</option>
                                        <option value="2">2.0 - Buruk</option>
                                        <option value="1">1.0 - Sangat Buruk</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="media" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">
                                        Foto / Video (Bisa pilih beberapa)
                                    </label>
                                    <input type="file" name="media[]" id="media" multiple accept="image/*,video/*"
                                           class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#13357B] file:text-white hover:file:bg-blue-900 file:cursor-pointer">
                                </div>
                            </div>

                            <div>
                                <label for="pesan" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Pesan Testimoni *</label>
                                <textarea name="pesan" id="pesan" rows="3" required placeholder="Ceritakan pengalaman seru Anda di destinasi ini..."
                                          class="w-full rounded-xl border-gray-300 bg-white text-sm text-gray-800 focus:border-[#13357B] focus:ring-[#13357B]">{{ old('pesan') }}</textarea>
                                @error('pesan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="px-6 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition font-brand uppercase tracking-wider">
                                Kirim Testimoni
                            </button>
                        </form>
                    @endrole
                @else
                    <div class="p-4 bg-blue-50 rounded-xl text-xs text-[#13357B] font-medium">
                        <a href="{{ route('login') }}" class="font-bold underline">Masuk akun</a> sebagai wisatawan untuk memberikan rating dan testimoni wisata ini.
                    </div>
                @endauth

                <!-- Daftar Testimoni Wisata Ini (Dengan Foto & Video) -->
                <div class="space-y-4">
                    @forelse ($wisata->testimonis as $testi)
                        <div class="p-5 rounded-2xl border border-gray-100 bg-gray-50/60 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#13357B] text-white font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($testi->user->name ?? 'W', 0, 2)) }}
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-sm text-gray-900">{{ $testi->user->name ?? 'Wisatawan' }}</h5>
                                        <span class="text-[11px] text-gray-400">{{ $testi->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1 text-amber-400 text-xs">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($testi->rating >= $i)
                                                <i class="fas fa-star"></i>
                                            @elseif ($testi->rating >= $i - 0.5)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-1 font-bold text-gray-700">({{ number_format($testi->rating, 1) }})</span>
                                    </div>

                                    @if (auth()->check() && auth()->id() === $testi->user_id)
                                        <form action="{{ route('testimoni.destroy', $testi) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan Anda ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="ml-2 px-2.5 py-1 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold transition inline-flex items-center gap-1"
                                                    title="Hapus ulasan saya">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <p class="text-sm text-gray-700 leading-relaxed">{{ $testi->pesan }}</p>

                            @if (is_array($testi->media) && count($testi->media) > 0)
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                                    @foreach ($testi->media as $m)
                                        @if (($m['type'] ?? '') === 'video')
                                            <video controls class="w-full h-32 object-cover rounded-xl border border-gray-200 bg-black">
                                                <source src="{{ asset('storage/' . $m['path']) }}">
                                            </video>
                                        @else
                                            <img src="{{ asset('storage/' . $m['path']) }}" alt="Foto Testimoni" class="w-full h-32 object-cover rounded-xl border border-gray-200">
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-6">Belum ada testimoni untuk destinasi wisata ini. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
