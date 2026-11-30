<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-travela-navy font-brand">
                        {{ $pemesanan ? 'Langkah 2 dari 2: Metode Pembayaran' : 'Langkah 1 dari 2: Data Pemesan' }}
                    </span>
                    <h1 class="font-brand text-2xl sm:text-3xl font-extrabold text-gray-900">
                        {{ $pemesanan ? 'Pilih Metode Pembayaran' : 'Formulir Pemesanan Tiket' }}
                    </h1>
                </div>
            </div>

            @if ($pemesanan && $pemesanan->batas_bayar)
                <div class="p-4 bg-blue-50 border-l-4 border-travela-navy rounded-xl flex justify-between items-center shadow-sm">
                    <span class="text-sm font-semibold text-travela-navy">
                        Status: <strong>Pending</strong> &bull; Selesaikan pembayaran kode <strong>{{ $pemesanan->kode_tiket }}</strong> sebelum waktu habis:
                    </span>
                    <span id="countdown-bayar" class="font-mono font-bold text-rose-600 text-sm bg-white px-3 py-1 rounded-full shadow-sm">Memuat...</span>
                </div>
            @endif

            <!-- Ringkasan Pesanan -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6">
                <h3 class="text-base font-bold text-gray-900 font-brand mb-4 pb-3 border-b border-gray-100">Ringkasan Pemesanan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-xs uppercase font-semibold text-gray-400">Destinasi Wisata</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $wisata->nama }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-semibold text-gray-400">Tanggal Kunjungan</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ \Carbon\Carbon::parse($tanggalKunjungan)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-semibold text-gray-400">Jumlah &amp; Total</p>
                        <p class="font-extrabold text-emerald-600 mt-0.5">{{ $jumlahTiket }} Tiket (Rp {{ number_format($totalHarga, 0, ',', '.') }})</p>
                        @if ($pemesanan && $pemesanan->diskon > 0)
                            <p class="text-[11px] text-travela-navy font-semibold mt-0.5">
                                Promo {{ $pemesanan->kode_promo }} (-Rp {{ number_format($pemesanan->diskon, 0, ',', '.') }})
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            @if (!$pemesanan)
                <!-- LANGKAH 1: FORM DATA PEMESAN -->
                <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6 sm:p-8">
                    <form action="{{ route('pemesanan.checkout.process') }}" method="POST" class="space-y-5">
                        @csrf

                        <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                        <input type="hidden" name="tanggal_kunjungan" value="{{ $tanggalKunjungan }}">
                        <input type="hidden" name="jumlah_tiket" value="{{ $jumlahTiket }}">

                        <div>
                            <label for="nama_pemesan" class="block text-sm font-semibold text-gray-700">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_pemesan" id="nama_pemesan" required
                                   value="{{ old('nama_pemesan', auth()->user()->name) }}"
                                   class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">
                            @error('nama_pemesan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email_pemesan" class="block text-sm font-semibold text-gray-700">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email_pemesan" id="email_pemesan" required
                                   value="{{ old('email_pemesan', auth()->user()->email) }}"
                                   class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">
                            @error('email_pemesan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- NOMOR TELEPON: MINIMAL 12 DIGIT, MAKSIMAL 13 DIGIT ANGKA -->
                        <div>
                            <label for="no_telepon" class="block text-sm font-semibold text-gray-700">
                                Nomor Telepon <span class="text-red-500">*</span>
                                <span class="text-xs text-rose-600 font-bold">(Minimal 12 digit, maksimal 13 digit)</span>
                            </label>
                            <input type="text" name="no_telepon" id="no_telepon" required
                                   minlength="12" maxlength="13" pattern="[0-9]{12,13}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
                                   placeholder="Contoh: 081234567890 (12 atau 13 digit)"
                                   value="{{ old('no_telepon', auth()->user()->no_telepon ?? '') }}"
                                   class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">
                            <p class="mt-1 text-[11px] text-gray-500">Nomor HP aktif Anda, hanya boleh berupa angka (12 s/d 13 digit).</p>
                            @error('no_telepon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="alamat" class="block text-sm font-semibold text-gray-700">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" rows="3" required
                                      placeholder="Masukkan alamat lengkap Anda..."
                                      class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">{{ old('alamat', auth()->user()->alamat ?? '') }}</textarea>
                            @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="kode_promo" class="block text-sm font-semibold text-gray-700">
                                Kode Promo / Kupon (Opsional)
                            </label>
                            <input type="text" name="kode_promo" id="kode_promo"
                                   value="{{ old('kode_promo') }}"
                                   placeholder="Masukkan kode promo jika ada (contoh: LIBURAN20)"
                                   class="mt-1.5 block w-full uppercase font-mono rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">
                            @error('kode_promo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between pt-5 border-t border-gray-100">
                            <a href="{{ route('wisata.show', $wisata) }}"
                               class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-full transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-7 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-sm font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                Lanjutkan Pembayaran &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <!-- LANGKAH 2: PILIH METODE PEMBAYARAN (STATUS SUDAH PENDING & TIMER BERJALAN) -->
                <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6 sm:p-8 space-y-6">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-gray-400 font-semibold uppercase block">Nama Pemesan</span>
                            <span class="font-bold text-gray-800">{{ $pemesanan->nama_pemesan }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 font-semibold uppercase block">No. Telepon / Email</span>
                            <span class="font-bold text-gray-800">{{ $pemesanan->no_telepon }} &bull; {{ $pemesanan->email_pemesan }}</span>
                        </div>
                    </div>

                    <form action="{{ route('pemesanan.pay.process', $pemesanan) }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Metode Pembayaran <span class="text-red-500">*</span>
                            </label>

                            @php
                                $metodeTersedia = is_array($wisata->metode_pembayaran) && count($wisata->metode_pembayaran) > 0
                                    ? $wisata->metode_pembayaran
                                    : [
                                        ['nama' => 'Transfer Bank (BCA)', 'nomor' => 'Rek: 123-456-7890 a/n Pengelola'],
                                        ['nama' => 'QRIS', 'nomor' => 'Scan QRIS di Lokasi / Aplikasi'],
                                        ['nama' => 'E-Wallet (DANA / OVO)', 'nomor' => '081234567890'],
                                    ];
                                $selectedMetode = old('metode_pembayaran', $pemesanan->metode_pembayaran ?? '');
                            @endphp

                            <div class="grid grid-cols-1 gap-3">
                                @foreach ($metodeTersedia as $m)
                                    @php
                                        $valString = $m['nama'] . ' (' . $m['nomor'] . ')';
                                    @endphp
                                    <label class="flex items-start space-x-3 p-4 border border-gray-200 rounded-xl cursor-pointer bg-gray-50/50 hover:bg-blue-50/50 hover:border-travela-navy/40 transition">
                                        <input type="radio" name="metode_pembayaran" value="{{ $valString }}"
                                               {{ $selectedMetode === $valString ? 'checked' : '' }} required
                                               class="mt-1 text-travela-navy focus:ring-travela-navy">
                                        <div class="flex-1">
                                            <span class="block text-sm font-bold text-gray-900">{{ $m['nama'] }}</span>
                                            <span class="block text-xs font-mono text-travela-navy mt-0.5">{{ $m['nomor'] }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('metode_pembayaran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between pt-5 border-t border-gray-100">
                            <button type="submit" name="action" value="bayar_nanti" formnovalidate
                                    class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-full transition">
                                Bayar Nanti
                            </button>

                            <button type="submit" name="action" value="bayar"
                                    class="px-7 py-2.5 bg-travela-navy hover:bg-blue-900 text-white text-sm font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @if ($pemesanan && $pemesanan->batas_bayar)
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const target = new Date("{{ $pemesanan->batas_bayar->toIso8601String() }}").getTime();
            const el = document.getElementById('countdown-bayar');
            const interval = setInterval(() => {
                const diff = target - Date.now();
                if (diff <= 0) {
                    clearInterval(interval);
                    el.textContent = 'Waktu Habis';
                    window.location.href = "{{ route('pemesanan.index', ['tab' => 'saya']) }}";
                    return;
                }
                const m = Math.floor(diff / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                el.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }, 1000);
        });
        </script>
    @endif
</x-app-layout>
