@php
    $isSearching = request()->filled('cari')
        || request()->filled('kategori_id')
        || request()->filled('sort')
        || request()->boolean('hanya_buka');
@endphp

@if ($wisatas->count() > 0)
    @if (!$isSearching)
        <!-- Carousel Mode (Saat tidak melakukan pencarian/filter) -->
        <div class="relative px-2 sm:px-6">
            <button type="button" data-carousel-target="wisata-carousel-track" data-carousel-dir="prev"
                    class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-gray-200 text-travela-navy hover:bg-travela-navy hover:text-white shadow-lg transition flex items-center justify-center">
                <i class="fas fa-chevron-left text-xs"></i>
            </button>

            <button type="button" data-carousel-target="wisata-carousel-track" data-carousel-dir="next"
                    class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-gray-200 text-travela-navy hover:bg-travela-navy hover:text-white shadow-lg transition flex items-center justify-center">
                <i class="fas fa-chevron-right text-xs"></i>
            </button>

            <div id="wisata-carousel-track" class="carousel-track cursor-grab select-none flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-4">
                @foreach ($wisatas as $w)
                    <div class="w-[300px] sm:w-[350px] shrink-0 snap-start flex flex-col justify-between bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:ring-2 hover:ring-travela-navy/40 hover:shadow-xl transition">
                        <a href="{{ route('wisata.show', $w) }}" class="block flex-1 cursor-pointer">
                            <x-kartu-wisata
                                :nama="$w->nama"
                                :kategori="$w->kategori->nama ?? 'Umum'"
                                :harga="$w->harga_tiket"
                                :statusBuka="$w->status_buka"
                                :gambar="$w->gambar"
                                :highlight="request('cari')"
                            >
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-map-marker-alt text-travela-navy mr-1"></i> {{ $w->lokasi }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Pemesanan: {{ $w->pemesanans_count }}x
                                </p>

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

                        @if (auth()->check() && (auth()->user()->hasRole('admin') || (auth()->user()->hasRole('pengelola') && $w->user_id === auth()->id())))
                            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                                <span class="text-slate-500 text-[11px]">
                                    {{ auth()->user()->hasRole('admin') ? 'Akses Admin' : 'Wisata Anda' }}
                                </span>
                                <div class="space-x-3">
                                    <a href="{{ route('wisata.edit', $w) }}" class="text-amber-600 hover:underline font-bold">
                                        Edit
                                    </a>

                                    <form action="{{ route('wisata.destroy', $w) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi wisata ini? Semua tiket paid/pending akan otomatis direfund.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline font-bold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- Grid Mode (Saat melakukan pencarian / filter) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($wisatas as $w)
                <div class="flex flex-col justify-between bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:ring-2 hover:ring-travela-navy/40 hover:shadow-xl transition">
                    <a href="{{ route('wisata.show', $w) }}" class="block flex-1 cursor-pointer">
                        <x-kartu-wisata
                            :nama="$w->nama"
                            :kategori="$w->kategori->nama ?? 'Umum'"
                            :harga="$w->harga_tiket"
                            :statusBuka="$w->status_buka"
                            :gambar="$w->gambar"
                            :highlight="request('cari')"
                        >
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-map-marker-alt text-travela-navy mr-1"></i> {{ $w->lokasi }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                Pemesanan: {{ $w->pemesanans_count }}x
                            </p>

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

                    @if (auth()->check() && (auth()->user()->hasRole('admin') || (auth()->user()->hasRole('pengelola') && $w->user_id === auth()->id())))
                        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-500 text-[11px]">
                                {{ auth()->user()->hasRole('admin') ? 'Akses Admin' : 'Wisata Anda' }}
                            </span>
                            <div class="space-x-3">
                                <a href="{{ route('wisata.edit', $w) }}" class="text-amber-600 hover:underline font-bold">
                                    Edit
                                </a>

                                <form action="{{ route('wisata.destroy', $w) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi wisata ini? Semua tiket paid/pending akan otomatis direfund.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $wisatas->links() }}
        </div>
    @endif
@else
    <div class="bg-white p-12 text-center rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500">Tidak ada destinasi wisata yang cocok dengan kriteria pencarian Anda.</p>
    </div>
@endif
