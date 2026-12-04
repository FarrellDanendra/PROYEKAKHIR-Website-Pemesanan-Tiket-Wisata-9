<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Card Container Utama -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Banner Foto Besar (Tanpa Label Kategori & Tanpa Label Buka/Tutup) -->
            <div class="relative w-full h-80 sm:h-96 bg-slate-100 overflow-hidden" data-aos="fade-in">
                @if ($wisata->gambar)
                    @php
                        $bannerSrc = \Illuminate\Support\Str::startsWith($wisata->gambar, ['data:', 'http://', 'https://'])
                            ? $wisata->gambar
                            : asset('storage/' . $wisata->gambar);
                    @endphp
                    <img src="{{ $bannerSrc }}" alt="{{ $wisata->nama }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 bg-slate-100">
                        <span class="text-sm font-medium">Foto Destinasi Belum Tersedia</span>
                    </div>
                @endif
            </div>

            <div class="p-8 sm:p-10 space-y-8">
                <!-- Info Header -->
                <div class="flex flex-col md:flex-row justify-between items-start gap-6 pb-6 border-b border-gray-100" data-aos="fade-up">
                    <div class="min-w-0 flex-1 space-y-2.5">
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 font-brand leading-tight">
                            {{ $wisata->nama }}
                        </h1>

                        <div class="space-y-1.5 pt-1 text-sm text-gray-600">
                            <p class="flex items-start gap-2 max-w-xl leading-relaxed">
                                <i class="fas fa-map-marker-alt text-[#13357B] mt-1 shrink-0"></i>
                                <span><span class="font-medium text-gray-500">Lokasi:</span> {{ $wisata->lokasi }}</span>
                            </p>

                            <p class="flex items-center gap-2">
                                <i class="fas fa-user text-[#13357B] shrink-0"></i>
                                <span><span class="font-medium text-gray-500">Dikelola oleh:</span> <strong class="font-bold text-gray-800">{{ $wisata->pengelola->name ?? 'Pengelola' }}</strong></span>
                            </p>

                            @if ($wisata->jam_operasional)
                                <p class="flex items-center gap-2 text-xs sm:text-sm text-[#13357B] font-semibold">
                                    <i class="fas fa-clock shrink-0"></i>
                                    <span>Jam Operasional: {{ $wisata->jam_operasional }}</span>
                                </p>
                            @endif
                        </div>

                        @if (! $wisata->status_buka)
                            <span class="inline-flex items-center mt-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                Status: Tutup
                            </span>
                        @elseif ($wisata->isBelumBuka())
                            <span class="inline-flex items-center mt-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                <i class="fas fa-calendar-alt mr-1.5"></i> Mulai Buka pada {{ $wisata->tanggal_buka->format('d M Y') }}
                            </span>
                        @endif
                    </div>

                    <div class="shrink-0 w-full md:w-auto bg-emerald-50/70 border border-emerald-100 rounded-2xl px-5 py-4 text-left md:text-right">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Harga Tiket Masuk</span>
                        <div class="mt-1 flex items-baseline md:justify-end gap-1 whitespace-nowrap">
                            <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-brand whitespace-nowrap">
                                Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-500 block font-medium mt-0.5">/ orang</span>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div data-aos="fade-up" data-aos-delay="50">
                    <h3 class="text-lg font-bold text-gray-900 font-brand mb-2">Deskripsi Destinasi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                        {{ $wisata->deskripsi }}
                    </p>
                </div>

                <!-- Fasilitas -->
                <div data-aos="fade-up" data-aos-delay="100">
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
                    @php
                        $minTanggalPemesanan = $wisata->minTanggalPemesanan();
                        $firstOpenDay = collect($tanggalTersedia)->firstWhere('is_tutup', false);
                        $defaultSelectedDate = $firstOpenDay['value'] ?? '';
                        $tutupMulaiStr = $wisata->tanggal_tutup_mulai ? $wisata->tanggal_tutup_mulai->toDateString() : '';
                        $tutupSelesaiStr = $wisata->tanggal_tutup_selesai ? $wisata->tanggal_tutup_selesai->toDateString() : $tutupMulaiStr;
                    @endphp
                    <div class="bg-slate-50 rounded-2xl p-4 sm:p-8 border border-slate-200"
                         x-data="{
                            statusBuka: {{ $wisata->status_buka ? 'true' : 'false' }},
                            todayStr: '{{ \Carbon\Carbon::today('Asia/Jakarta')->toDateString() }}',
                            minDate: '{{ $minTanggalPemesanan }}',
                            tutupMulai: '{{ $tutupMulaiStr }}',
                            tutupSelesai: '{{ $tutupSelesaiStr }}',
                            selectedDate: '{{ $defaultSelectedDate }}',
                            jumlahTiket: 1,
                            harga: {{ (int) $wisata->harga_tiket }},
                            viewYear: {{ (int) \Carbon\Carbon::parse($defaultSelectedDate ?: $minTanggalPemesanan)->format('Y') }},
                            viewMonth: {{ (int) \Carbon\Carbon::parse($defaultSelectedDate ?: $minTanggalPemesanan)->format('n') - 1 }},
                            monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                            isDateBlocked(dateStr) {
                                if (!this.statusBuka || !dateStr) return true;
                                if (dateStr < this.minDate) return true;
                                if (this.tutupMulai && dateStr >= this.tutupMulai && dateStr <= (this.tutupSelesai || this.tutupMulai)) {
                                    return true;
                                }
                                return false;
                            },
                            isSelectedDateBlocked() {
                                return this.isDateBlocked(this.selectedDate);
                            },
                            canGoPrevMonth() {
                                const parts = this.minDate.split('-');
                                const minY = parseInt(parts[0], 10);
                                const minM = parseInt(parts[1], 10) - 1;
                                return this.viewYear > minY || (this.viewYear === minY && this.viewMonth > minM);
                            },
                            prevMonth() {
                                if (!this.canGoPrevMonth()) return;
                                if (this.viewMonth === 0) {
                                    this.viewMonth = 11;
                                    this.viewYear--;
                                } else {
                                    this.viewMonth--;
                                }
                            },
                            nextMonth() {
                                if (this.viewMonth === 11) {
                                    this.viewMonth = 0;
                                    this.viewYear++;
                                } else {
                                    this.viewMonth++;
                                }
                            },
                            calendarCells() {
                                const firstDay = new Date(this.viewYear, this.viewMonth, 1);
                                const startOffset = (firstDay.getDay() + 6) % 7;
                                const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
                                const cells = [];
                                for (let i = 0; i < startOffset; i++) {
                                    cells.push({ empty: true, key: 'e-' + i });
                                }
                                for (let d = 1; d <= daysInMonth; d++) {
                                    const mm = String(this.viewMonth + 1).padStart(2, '0');
                                    const dd = String(d).padStart(2, '0');
                                    const dateStr = this.viewYear + '-' + mm + '-' + dd;
                                    const isPastOrBeforeMin = dateStr < this.minDate;
                                    const isClosedTemp = !!(this.tutupMulai && dateStr >= this.tutupMulai && dateStr <= (this.tutupSelesai || this.tutupMulai));
                                    const disabled = !this.statusBuka || isPastOrBeforeMin || isClosedTemp;
                                    cells.push({
                                        empty: false,
                                        key: dateStr,
                                        day: d,
                                        dateStr: dateStr,
                                        disabled: disabled,
                                        isClosed: !this.statusBuka || isClosedTemp,
                                    });
                                }
                                return cells;
                            }
                         }"
                         x-init="$watch('selectedDate', (val) => {
                            if (val && /^\d{4}-\d{2}-\d{2}$/.test(val)) {
                                const p = val.split('-');
                                viewYear = parseInt(p[0], 10);
                                viewMonth = parseInt(p[1], 10) - 1;
                            }
                         })">
                        <h3 class="text-xl font-bold text-gray-900 font-brand mb-4">
                            Pemesanan Tiket Online
                        </h3>

                        @if (! $wisata->status_buka)
                            <div class="mb-5 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-xl text-xs sm:text-sm text-rose-800 font-semibold">
                                Destinasi wisata ini berstatus <strong>Tutup</strong>. Pemesanan tiket saat ini dinonaktifkan.
                            </div>
                        @elseif ($wisata->isBelumBuka())
                            <div class="mb-5 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-xl text-xs sm:text-sm text-amber-900 font-semibold">
                                <i class="fas fa-info-circle mr-1.5"></i>
                                Mulai Buka pada <strong>{{ $wisata->tanggal_buka->format('d M Y') }}</strong>. Pemilihan tanggal tiket hanya tersedia mulai tanggal tersebut.
                            </div>
                        @endif

                        @if ($wisata->status_buka && $wisata->tanggal_tutup_mulai)
                            <div class="mb-5 p-3.5 bg-rose-50/70 border border-rose-200 rounded-xl text-xs text-rose-700 font-medium">
                                <i class="fas fa-calendar-times mr-1.5"></i>
                                Tutup sementara pada tanggal <strong>{{ $wisata->tanggal_tutup_mulai->format('d M Y') }}</strong>
                                @if ($wisata->tanggal_tutup_selesai && $wisata->tanggal_tutup_selesai->ne($wisata->tanggal_tutup_mulai))
                                    s/d <strong>{{ $wisata->tanggal_tutup_selesai->format('d M Y') }}</strong>
                                @endif.
                            </div>
                        @endif

                        <form action="{{ route('pemesanan.checkout') }}" method="GET" class="space-y-6">
                            <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                            <input type="hidden" name="tanggal_kunjungan" :value="selectedDate">

                            <!-- Kalender Grid 7 Kolom -->
                            <div class="bg-white rounded-2xl border border-gray-200 p-3 sm:p-5 shadow-sm">
                                <div class="flex items-center justify-center mb-3 sm:mb-4">
                                    <h4 class="text-sm sm:text-base font-extrabold text-gray-900 font-brand tracking-wide"
                                        x-text="monthNames[viewMonth] + ' ' + viewYear"></h4>
                                </div>

                                <!-- Header Nama Hari -->
                                <div class="grid grid-cols-7 gap-1 sm:gap-1.5 text-center mb-2 pb-2 border-b border-gray-100">
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><span class="hidden sm:inline">Senin</span><span class="sm:hidden">Sen</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><span class="hidden sm:inline">Selasa</span><span class="sm:hidden">Sel</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><span class="hidden sm:inline">Rabu</span><span class="sm:hidden">Rab</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><span class="hidden sm:inline">Kamis</span><span class="sm:hidden">Kam</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><span class="hidden sm:inline">Jumat</span><span class="sm:hidden">Jum</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-blue-600"><span class="hidden sm:inline">Sabtu</span><span class="sm:hidden">Sab</span></div>
                                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-rose-500"><span class="hidden sm:inline">Minggu</span><span class="sm:hidden">Min</span></div>
                                </div>

                                <!-- Grid Angka Tanggal -->
                                <div class="grid grid-cols-7 gap-1 sm:gap-1.5">
                                    <template x-for="cell in calendarCells()" :key="cell.key">
                                        <div>
                                            <template x-if="cell.empty">
                                                <div class="h-9 sm:h-11"></div>
                                            </template>
                                            <template x-if="!cell.empty">
                                                <button type="button"
                                                        :disabled="cell.disabled"
                                                        @click="if (!cell.disabled) selectedDate = cell.dateStr"
                                                        :class="cell.disabled
                                                            ? (cell.isClosed
                                                                ? 'bg-rose-50/70 text-rose-300 border-rose-100 cursor-not-allowed line-through'
                                                                : 'bg-slate-50 text-slate-300 border-transparent cursor-not-allowed')
                                                            : (selectedDate === cell.dateStr
                                                                ? 'bg-[#13357B] text-white border-[#13357B] shadow-md ring-2 ring-blue-300'
                                                                : 'bg-white text-gray-800 border-gray-200 hover:border-blue-400 hover:bg-blue-50/60 cursor-pointer')"
                                                        class="w-full h-9 sm:h-11 rounded-lg sm:rounded-xl border text-xs sm:text-sm font-bold flex items-center justify-center transition"
                                                        x-text="cell.day">
                                                </button>
                                            </template>
                                        </div>
                                    </template>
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
                                <input type="date" id="custom_date" min="{{ $minTanggalPemesanan }}" x-model="selectedDate"
                                       {{ $wisata->status_buka ? '' : 'disabled' }}
                                       class="rounded-xl border-gray-300 text-sm focus:ring-blue-600 focus:border-blue-600 disabled:bg-gray-100 disabled:cursor-not-allowed">
                            </div>

                            <div x-show="statusBuka && selectedDate && isSelectedDateBlocked()" style="display: none;"
                                 class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-700">
                                Tanggal yang Anda pilih sedang tidak tersedia (belum buka atau masuk jadwal tutup sementara). Silakan pilih tanggal lain.
                            </div>

                            <!-- Ringkasan & Submit -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-slate-200">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6 w-full sm:w-auto">
                                    <div class="bg-white p-3.5 sm:p-0 sm:bg-transparent rounded-xl border border-gray-200 sm:border-0 flex items-center justify-between sm:block">
                                        <label for="jumlah_tiket" class="block text-xs font-bold uppercase tracking-wider text-gray-500 sm:mb-1">
                                            Jumlah Tiket
                                        </label>
                                        <input type="number" name="jumlah_tiket" id="jumlah_tiket" min="1" max="20" x-model.number="jumlahTiket"
                                               class="w-24 rounded-xl border-gray-300 text-sm font-bold text-center sm:text-left">
                                    </div>
                                    <div class="bg-white p-3.5 sm:p-0 sm:bg-transparent rounded-xl border border-gray-200 sm:border-0 flex items-center justify-between sm:block">
                                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-500 sm:mb-1">Tanggal Terpilih</span>
                                        <span class="text-sm font-bold text-gray-800 whitespace-nowrap" x-text="selectedDate"></span>
                                    </div>
                                    <div class="bg-white p-3.5 sm:p-0 sm:bg-transparent rounded-xl border border-gray-200 sm:border-0 flex items-center justify-between sm:block">
                                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-500 sm:mb-1">Total Biaya</span>
                                        <span class="text-lg sm:text-xl font-black text-emerald-600 font-brand whitespace-nowrap" x-text="'Rp ' + (harga * (jumlahTiket || 1)).toLocaleString('id-ID')"></span>
                                    </div>
                                </div>

                                @if ($wisata->status_buka)
                                    <button type="submit"
                                            :disabled="isSelectedDateBlocked()"
                                            class="py-3 px-8 bg-blue-700 hover:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-sm rounded-full shadow-lg transition font-brand uppercase tracking-wider">
                                        Pesan Sekarang
                                    </button>
                                @else
                                    <button type="button" disabled
                                            class="py-3 px-8 bg-rose-100 text-rose-700 text-xs font-bold rounded-full uppercase tracking-wider cursor-not-allowed">
                                        Destinasi Sedang Tutup
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Testimoni & Rating Pengunjung -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 sm:p-10 space-y-8" data-aos="fade-up">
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

                <!-- Daftar Testimoni Wisata Ini (Dengan Foto & Video + Lightbox Preview) -->
                <div class="space-y-4"
                     x-data="{
                        lightboxOpen: false,
                        mediaItems: [],
                        currentIndex: 0,
                        openLightbox(items, index) {
                            this.mediaItems = items;
                            this.currentIndex = index;
                            this.lightboxOpen = true;
                            document.body.style.overflow = 'hidden';
                        },
                        closeLightbox() {
                            this.lightboxOpen = false;
                            this.mediaItems = [];
                            document.body.style.overflow = '';
                        },
                        prevMedia() {
                            if (this.mediaItems.length <= 1) return;
                            this.currentIndex = (this.currentIndex - 1 + this.mediaItems.length) % this.mediaItems.length;
                        },
                        nextMedia() {
                            if (this.mediaItems.length <= 1) return;
                            this.currentIndex = (this.currentIndex + 1) % this.mediaItems.length;
                        }
                     }"
                     @keydown.window.escape="if (lightboxOpen) closeLightbox()"
                     @keydown.window.arrow-left="if (lightboxOpen) prevMedia()"
                     @keydown.window.arrow-right="if (lightboxOpen) nextMedia()">
                    @forelse ($wisata->testimonis as $testi)
                        <div class="p-5 rounded-2xl border border-gray-100 bg-gray-50/60 space-y-3" data-aos="fade-up" data-aos-delay="{{ min($loop->index * 50, 200) }}">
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
                                @php
                                    $resolvedMedia = collect($testi->media)->map(function ($m) {
                                        $mediaPath = $m['path'] ?? '';
                                        $mediaSrc = \Illuminate\Support\Str::startsWith($mediaPath, ['data:', 'http://', 'https://'])
                                            ? $mediaPath
                                            : asset('storage/' . ltrim($mediaPath, '/'));
                                        return [
                                            'type' => ($m['type'] ?? 'image') === 'video' ? 'video' : 'image',
                                            'src' => $mediaSrc,
                                        ];
                                    })->values()->all();
                                @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                                    @foreach ($resolvedMedia as $mIdx => $m)
                                        <button type="button"
                                                @click='openLightbox(@json($resolvedMedia), {{ $mIdx }})'
                                                class="group relative w-full h-32 rounded-xl overflow-hidden border border-gray-200 bg-black/5 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#13357B]">
                                            @if ($m['type'] === 'video')
                                                <video muted preload="metadata" class="w-full h-full object-cover bg-black pointer-events-none">
                                                    <source src="{{ $m['src'] }}">
                                                </video>
                                                <span class="absolute inset-0 bg-black/30 group-hover:bg-black/45 flex items-center justify-center transition">
                                                    <span class="w-10 h-10 rounded-full bg-white/90 text-[#13357B] flex items-center justify-center shadow-md group-hover:scale-110 transition">
                                                        <i class="fas fa-play text-xs ml-0.5"></i>
                                                    </span>
                                                </span>
                                            @else
                                                <img src="{{ $m['src'] }}" alt="Foto Testimoni" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                                <span class="absolute inset-0 bg-black/0 group-hover:bg-black/25 flex items-center justify-center transition">
                                                    <span class="opacity-0 group-hover:opacity-100 w-9 h-9 rounded-full bg-white/90 text-[#13357B] flex items-center justify-center shadow transition">
                                                        <i class="fas fa-search-plus text-xs"></i>
                                                    </span>
                                                </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-6">Belum ada testimoni untuk destinasi wisata ini. Jadilah yang pertama!</p>
                    @endforelse

                    <!-- Modal Lightbox Media Testimoni (Geser Kanan / Kiri) -->
                    <div x-show="lightboxOpen"
                         x-transition.opacity.duration.200ms
                         style="display: none;"
                         @click.self="closeLightbox()"
                         class="fixed inset-0 z-[100] bg-slate-950/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
                        <button type="button"
                                @click="closeLightbox()"
                                aria-label="Tutup pratinjau"
                                class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition">
                            <i class="fas fa-times text-lg"></i>
                        </button>

                        <button type="button"
                                x-show="mediaItems.length > 1"
                                @click="prevMedia()"
                                aria-label="Media sebelumnya"
                                class="absolute left-3 sm:left-6 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition shadow-lg">
                            <i class="fas fa-chevron-left text-base"></i>
                        </button>

                        <div class="relative max-w-4xl w-full flex flex-col items-center justify-center gap-3" @click.stop>
                            <template x-if="mediaItems[currentIndex]">
                                <div class="w-full flex items-center justify-center">
                                    <template x-if="mediaItems[currentIndex].type === 'video'">
                                        <video :key="mediaItems[currentIndex].src"
                                               controls
                                               autoplay
                                               class="max-h-[80vh] max-w-full rounded-2xl shadow-2xl bg-black border border-white/10">
                                            <source :src="mediaItems[currentIndex].src">
                                        </video>
                                    </template>
                                    <template x-if="mediaItems[currentIndex].type !== 'video'">
                                        <img :src="mediaItems[currentIndex].src"
                                             alt="Detail Media Testimoni"
                                             class="max-h-[80vh] max-w-full object-contain rounded-2xl shadow-2xl border border-white/10">
                                    </template>
                                </div>
                            </template>

                            <div x-show="mediaItems.length > 1"
                                 class="px-3.5 py-1 rounded-full bg-white/15 text-white text-xs font-semibold tracking-wider">
                                <span x-text="(currentIndex + 1) + ' / ' + mediaItems.length"></span>
                            </div>
                        </div>

                        <button type="button"
                                x-show="mediaItems.length > 1"
                                @click="nextMedia()"
                                aria-label="Media berikutnya"
                                class="absolute right-3 sm:right-6 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition shadow-lg">
                            <i class="fas fa-chevron-right text-base"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
