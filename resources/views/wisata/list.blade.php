@if ($wisatas->count() > 0)
    <div x-data="{ showAll: false }">
        <!-- Grid Vertikal 3 Kolom (Tampil 3 Card Awal, Lainnya Muncul ke Bawah Saat Klik Lihat Lainnya) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($wisatas as $w)
                <div @if ($loop->index >= 3) x-show="showAll" x-transition style="display: none;" @else data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" @endif
                     class="flex flex-col justify-between bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:ring-2 hover:ring-travela-navy/40 hover:shadow-xl transition">
                    <a href="{{ route('wisata.show', $w) }}" class="block flex-1 cursor-pointer">
                        <x-kartu-wisata
                            :nama="$w->nama"
                            :harga="$w->harga_tiket"
                            :gambar="$w->gambar"
                            :highlight="request('cari')"
                        >
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-map-marker-alt text-travela-navy mr-1"></i> {{ $w->lokasi }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                Pemesanan: {{ $w->pemesanans_count }}x
                            </p>

                            @php
                                $statusBadge = $w->statusOperasionalBadge();
                            @endphp
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['label'] }}
                                </span>
                                @if ($statusBadge['key'] === 'akan_buka' && $w->tanggal_buka)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        Mulai Buka pada {{ $w->tanggal_buka->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            @if (auth()->check() && auth()->user()->hasRole('pengelola'))
                                <div class="mt-3">
                                    @if ($w->user_id === auth()->id())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            Dikelola oleh Anda
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                            Pengelola: {{ $w->pengelola->name ?? 'Lainnya' }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </x-kartu-wisata>
                    </a>
                </div>
            @endforeach
        </div>

        @if ($wisatas->count() > 3)
            <div class="mt-10 text-center" x-show="!showAll">
                <button type="button"
                        @click="showAll = true"
                        class="px-8 py-3 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow-lg transition font-brand uppercase tracking-wider inline-flex items-center gap-2">
                    <span>Lihat Lainnya</span>
                    <i class="fas fa-chevron-down text-[11px]"></i>
                </button>
            </div>
        @endif
    </div>
@else
    <div class="bg-white p-12 text-center rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500">Tidak ada destinasi wisata yang cocok dengan kriteria pencarian Anda.</p>
    </div>
@endif
