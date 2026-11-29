<x-app-layout>
    <!-- Hero Banner Khas Travela -->
    <div class="bg-travela-navy text-white py-16 px-4 sm:px-6 lg:px-8 border-b border-white/10">
        <div class="max-w-5xl mx-auto text-center space-y-4">
            <span class="text-xs uppercase tracking-widest text-blue-200 font-bold block font-brand">
                Eksplorasi Nusantara
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight font-brand text-white">
                Temukan Destinasi Wisata Terbaik
            </h1>
            <p class="text-sm sm:text-base text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Pesan tiket masuk wisata resmi dengan proses yang mudah, instan, dan terjamin keasliannya.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 space-y-8 pb-16">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 bg-amber-50 border-l-4 border-amber-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-amber-800">{{ session('info') }}</p>
            </div>
        @endif

        <!-- Card Filter & Pencarian Travela -->
        <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 border border-gray-100">
            <form action="{{ route('wisata.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label for="cari" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                        Cari Destinasi
                    </label>
                    <input type="text" name="cari" id="cari" value="{{ request('cari') }}"
                           placeholder="Ketik nama atau lokasi..."
                           class="w-full text-sm rounded-xl border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label for="kategori_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                        Kategori Wisata
                    </label>
                    <select name="kategori_id" id="kategori_id"
                            class="w-full text-sm rounded-xl border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sort" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                        Urutkan Berdasarkan
                    </label>
                    <select name="sort" id="sort"
                            class="w-full text-sm rounded-xl border-gray-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                        <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama Destinasi (A-Z)</option>
                        <option value="harga_tiket" {{ request('sort') == 'harga_tiket' ? 'selected' : '' }}>Harga Tiket</option>
                    </select>
                </div>

                <div class="flex items-center h-10">
                    <label class="flex items-center cursor-pointer space-x-2">
                        <input type="checkbox" name="hanya_buka" value="1" {{ request('hanya_buka') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-700 focus:ring-blue-600">
                        <span class="text-sm font-medium text-gray-700">Hanya yang Buka</span>
                    </label>
                </div>

                <div class="flex space-x-2">
                    <button type="submit"
                            class="flex-1 py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow transition uppercase tracking-wider font-brand">
                        Terapkan
                    </button>
                    <a href="{{ route('wisata.index') }}"
                       class="py-2.5 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Daftar List Card -->
        <div id="wisata-list-container">
            @include('wisata.list')
        </div>
    </div>
</x-app-layout>