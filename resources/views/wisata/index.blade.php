<x-app-layout>
    <!-- Hero Banner Khas Travela -->
    <section id="home" class="travela-hero text-white py-24 md:py-32 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-4xl mx-auto text-center space-y-5">
            <span class="text-xs sm:text-sm uppercase tracking-[0.25em] text-blue-200 font-bold block font-brand">
                Explore Nusantara
            </span>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight font-brand text-white leading-tight">
                Let's Explore Nusantara Together!
            </h1>
            <p class="text-sm sm:text-base text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Temukan dan pesan tiket destinasi wisata terbaik di Indonesia secara online dengan proses instan, aman, dan e-ticket resmi terverifikasi.
            </p>
            <div class="pt-3">
                <a href="#destinasi" class="inline-block px-8 py-3.5 bg-travela-navy hover:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-full shadow-xl border border-white/20 transition font-brand uppercase tracking-wider">
                    Discover Now
                </a>
            </div>
        </div>
    </section>

    <!-- Overlapping Blue Pill Search Bar -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        @if (session('success'))
            <div class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('info'))
            <div class="mb-4 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-amber-800">{{ session('info') }}</p>
            </div>
        @endif

        <div class="bg-travela-navy/95 backdrop-blur-md rounded-3xl md:rounded-full p-4 md:p-5 shadow-2xl border border-white/20">
            <form action="{{ route('wisata.index') }}#destinasi" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-4">
                    <input type="text" name="cari" id="cari" value="{{ request('cari') }}"
                           placeholder="Cari nama destinasi atau lokasi..."
                           class="w-full px-5 py-3 text-sm rounded-full border-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800">
                </div>

                <div class="md:col-span-3">
                    <select name="kategori_id" id="kategori_id"
                            class="w-full px-4 py-3 text-sm rounded-full border-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-700">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="sort" id="sort"
                            class="w-full px-4 py-3 text-sm rounded-full border-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-700">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                        <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="harga_tiket" {{ request('sort') == 'harga_tiket' ? 'selected' : '' }}>Harga Tiket</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center justify-end gap-2">
                    <label class="flex items-center cursor-pointer space-x-1.5 text-white text-xs font-medium px-2">
                        <input type="checkbox" name="hanya_buka" value="1" {{ request('hanya_buka') ? 'checked' : '' }}
                               class="rounded border-white/40 text-blue-600 focus:ring-blue-400">
                        <span>Buka</span>
                    </label>
                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-full shadow-lg transition uppercase tracking-wider font-brand">
                        Search
                    </button>
                    @if (request()->hasAny(['cari', 'kategori_id', 'sort', 'hanya_buka']))
                        <a href="{{ route('wisata.index') }}"
                           class="px-4 py-3 bg-white/15 hover:bg-white/25 text-white text-xs font-semibold rounded-full transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Popular Destination / Katalog Wisata -->
    <section id="destinasi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-10">
            <span class="section-title-line">Destination</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 font-brand mt-2">
                Destinasi Wisata Populer
            </h2>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap justify-center gap-2.5 mb-10">
            <a href="{{ route('wisata.index') }}#destinasi"
               class="px-6 py-2 rounded-full text-xs font-bold font-brand uppercase tracking-wider transition border {{ !request('kategori_id') ? 'bg-travela-navy text-white border-travela-navy shadow-md' : 'bg-white text-travela-navy border-travela-navy/30 hover:bg-travela-navy hover:text-white' }}">
                Semua
            </a>
            @foreach ($kategoris as $kat)
                <a href="{{ route('wisata.index', array_merge(request()->except('page'), ['kategori_id' => $kat->id])) }}#destinasi"
                   class="px-6 py-2 rounded-full text-xs font-bold font-brand uppercase tracking-wider transition border {{ request('kategori_id') == $kat->id ? 'bg-travela-navy text-white border-travela-navy shadow-md' : 'bg-white text-travela-navy border-travela-navy/30 hover:bg-travela-navy hover:text-white' }}">
                    {{ $kat->nama }}
                </a>
            @endforeach
        </div>

        <!-- Daftar List Card -->
        <div id="wisata-list-container">
            @include('wisata.list')
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="bg-white py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="about-frame rounded-xl overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80"
                         alt="Tentang Travela"
                         class="w-full h-[380px] object-cover">
                </div>
            </div>
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center space-x-3">
                    <span class="text-xs uppercase font-bold tracking-widest text-travela-navy font-brand">About Us</span>
                    <span class="w-10 h-0.5 bg-travela-navy"></span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 font-brand">
                    Welcome to <span class="text-travela-navy">Travela</span>
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Travela adalah platform pemesanan tiket wisata resmi yang menghubungkan wisatawan dengan pengelola destinasi terbaik di seluruh Indonesia. Nikmati kemudahan memilih jadwal kunjungan, pembayaran instan, dan check-in cepat di lokasi.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm text-gray-700 font-medium">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>Tiket Resmi & Terverifikasi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>Pilihan Destinasi Terbaik</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>Pembayaran Aman & Cepat</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>E-Ticket & Invoice PDF Instan</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>Pengajuan Refund Transparan</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-arrow-right text-travela-navy"></i>
                        <span>Layanan Bantuan 24/7</span>
                    </div>
                </div>
                <div class="pt-4">
                    <a href="#destinasi" class="inline-block px-7 py-3 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                        Jelajahi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Services Section -->
    <section id="services" class="bg-gray-50 py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="section-title-line">Services</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 font-brand mt-2">
                    Our Services
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="service-card bg-white rounded-2xl p-6 flex items-center justify-between gap-5 shadow-sm">
                    <div class="text-right flex-1">
                        <h4 class="text-lg font-bold text-gray-900 font-brand">Pemesanan Tiket Instan</h4>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            Pesan tiket masuk destinasi wisata kapan saja tanpa antre di loket masuk.
                        </p>
                    </div>
                    <div class="w-16 h-16 shrink-0 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-globe text-3xl text-travela-navy service-icon"></i>
                    </div>
                </div>

                <div class="service-card bg-white rounded-2xl p-6 flex items-center gap-5 shadow-sm">
                    <div class="w-16 h-16 shrink-0 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-3xl text-travela-navy service-icon"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-bold text-gray-900 font-brand">E-Ticket & Check-In Cepat</h4>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            Dapatkan kode tiket unik dan invoice PDF yang langsung divalidasi petugas di pintu masuk.
                        </p>
                    </div>
                </div>

                <div class="service-card bg-white rounded-2xl p-6 flex items-center justify-between gap-5 shadow-sm">
                    <div class="text-right flex-1">
                        <h4 class="text-lg font-bold text-gray-900 font-brand">Pembayaran Fleksibel</h4>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            Mendukung berbagai metode pembayaran sesuai kebutuhan transaksi Anda.
                        </p>
                    </div>
                    <div class="w-16 h-16 shrink-0 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-wallet text-3xl text-travela-navy service-icon"></i>
                    </div>
                </div>

                <div class="service-card bg-white rounded-2xl p-6 flex items-center gap-5 shadow-sm">
                    <div class="w-16 h-16 shrink-0 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-shield-alt text-3xl text-travela-navy service-icon"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-bold text-gray-900 font-brand">Jaminan Refund</h4>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            Ajukan pengembalian dana dengan mudah jika terjadi perubahan rencana perjalanan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Online Booking Banner -->
    <section class="travela-booking-bg text-white py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="text-xs uppercase font-bold tracking-widest text-blue-200 font-brand">Booking</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold font-brand">Online Booking</h2>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Rencanakan liburan Anda lebih awal. Pilih destinasi favorit, tentukan tanggal kunjungan, dan amankan tiket masuk Anda sebelum kehabisan kuota.
                </p>
                <div class="pt-2">
                    <a href="#destinasi" class="inline-block px-7 py-3 bg-white text-travela-navy hover:bg-blue-50 text-xs font-bold rounded-full shadow-lg transition font-brand uppercase tracking-wider">
                        Lihat Semua Wisata
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 sm:p-8">
                <h3 class="text-xl font-bold font-brand mb-4">Cari Paket Destinasi Cepat</h3>
                <form action="{{ route('wisata.index') }}#destinasi" method="GET" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" name="cari" placeholder="Nama Destinasi / Kota"
                           class="w-full px-4 py-3 rounded-lg bg-white text-gray-800 text-sm border-none">
                    <select name="kategori_id" class="w-full px-4 py-3 rounded-lg bg-white text-gray-700 text-sm border-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="sm:col-span-2 py-3.5 bg-travela-navy hover:bg-blue-800 text-white text-xs font-bold rounded-lg shadow-lg transition uppercase tracking-wider font-brand border border-white/20">
                        Cari & Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div class="text-center flex-1">
                    <span class="section-title-line">Testimonial</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 font-brand mt-2">
                        Our Clients Say!!!
                    </h2>
                </div>
            </div>

            @if ($testimonis->count() > 0)
                <div class="relative px-2 sm:px-6">
                    <button type="button" data-carousel-target="testimoni-carousel-track" data-carousel-dir="prev"
                            class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-gray-200 text-travela-navy hover:bg-travela-navy hover:text-white shadow-lg transition flex items-center justify-center">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>

                    <button type="button" data-carousel-target="testimoni-carousel-track" data-carousel-dir="next"
                            class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-gray-200 text-travela-navy hover:bg-travela-navy hover:text-white shadow-lg transition flex items-center justify-center">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>

                    <div id="testimoni-carousel-track" class="carousel-track cursor-grab select-none flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-4">
                        @foreach ($testimonis as $t)
                            <div class="w-[300px] sm:w-[350px] shrink-0 snap-start bg-white border border-gray-200/80 shadow-sm rounded-2xl p-6 text-center flex flex-col justify-between min-h-[250px]">
                                <p class="text-xs text-gray-600 leading-relaxed mb-6 line-clamp-4 break-words">
                                    "{{ $t->pesan }}"
                                </p>
                                <div>
                                    <div class="w-12 h-12 mx-auto rounded-full bg-travela-navy text-white font-bold flex items-center justify-center mb-2">
                                        {{ strtoupper(substr($t->user->name ?? 'W', 0, 2)) }}
                                    </div>
                                    <h5 class="font-bold text-gray-900 text-sm font-brand">{{ $t->user->name ?? 'Wisatawan' }}</h5>
                                    <span class="text-xs text-travela-navy font-semibold">{{ $t->wisata->nama ?? 'Destinasi Wisata' }}</span>
                                    <div class="text-amber-400 text-xs mt-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($t->rating >= $i)
                                                <i class="fas fa-star"></i>
                                            @elseif ($t->rating >= $i - 0.5)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-1 text-[11px] text-gray-500">({{ number_format($t->rating, 1) }})</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-sm text-gray-400">
                    Belum ada testimoni pengunjung. Kunjungi salah satu destinasi wisata untuk memberikan ulasan pertama!
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section id="newsletter" class="travela-newsletter-bg text-white py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-4">
            <span class="text-xs uppercase font-bold tracking-widest text-blue-200 font-brand">Subscribe</span>
            <h2 class="text-3xl font-extrabold font-brand">Our Newsletter</h2>
            <p class="text-xs sm:text-sm text-blue-100">
                Masukkan email Anda untuk mendapatkan kode promo tiket wisata spesial langsung di notifikasi akun Anda (syarat: minimal 3x pembelian tiket, maks. 2x kirim/hari).
            </p>
            @if (session('error'))
                <div class="max-w-xl mx-auto p-3 bg-rose-500/90 text-white text-xs font-semibold rounded-xl shadow">
                    {{ session('error') }}
                </div>
            @endif
            @auth
                @php
                    $userPurchases = \App\Models\Pemesanan::where('user_id', auth()->id())->whereIn('status', ['paid', 'sudah_digunakan'])->count();
                @endphp
                <p class="text-[11px] font-semibold text-blue-200">
                    Status Pembelian Tiket Anda: {{ $userPurchases }}/3
                </p>
            @endauth
            <form action="{{ route('subscribe') }}" method="POST" class="mt-4 flex flex-col sm:flex-row items-center gap-2 bg-white p-1.5 rounded-full max-w-xl mx-auto shadow-xl">
                @csrf
                <input type="email" name="email" required value="{{ auth()->user()->email ?? '' }}" placeholder="Masukkan alamat email Anda..." class="flex-1 px-5 py-2.5 text-sm text-gray-800 border-none focus:ring-0 rounded-full">
                <button type="submit" class="w-full sm:w-auto px-7 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-xs font-bold rounded-full transition font-brand uppercase tracking-wider">
                    Subscribe
                </button>
            </form>
        </div>
    </section>
</x-app-layout>
