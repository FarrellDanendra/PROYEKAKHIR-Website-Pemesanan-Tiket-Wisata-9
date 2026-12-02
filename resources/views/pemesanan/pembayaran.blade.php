<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-[#13357B] font-brand">
                        Pemesanan &amp; Pembayaran Tiket
                    </span>
                    <h1 class="font-brand text-2xl sm:text-3xl font-extrabold text-gray-900">
                        Formulir Pemesanan Tiket
                    </h1>
                </div>
                <a href="{{ $pemesanan ? route('wisatawan.dashboard') : route('wisata.show', $wisata) }}"
                   class="text-xs font-bold text-[#13357B] hover:underline">
                    &larr; Kembali
                </a>
            </div>

            @error('checkout_token')
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-rose-800">{{ $message }}</p>
                    <a href="{{ route('wisatawan.dashboard') }}"
                       class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-full shrink-0 text-center">
                        Buka Dashboard
                    </a>
                </div>
            @enderror

            @if ($pemesanan && $pemesanan->batas_bayar)
                <div class="p-4 bg-blue-50 border-l-4 border-[#13357B] rounded-xl flex flex-col sm:flex-row justify-between sm:items-center gap-2 shadow-sm">
                    <span class="text-sm font-semibold text-[#13357B]">
                        Status: <strong>Pending</strong> &bull; Pilih metode &amp; unggah bukti pembayaran kode <strong>{{ $pemesanan->kode_tiket }}</strong> sebelum waktu habis:
                    </span>
                    <span id="countdown-bayar" class="font-mono font-bold text-rose-600 text-sm bg-white px-3 py-1 rounded-full shadow-sm self-start sm:self-auto">Memuat...</span>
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
                            <p class="text-[11px] text-[#13357B] font-semibold mt-0.5">
                                Promo {{ $pemesanan->kode_promo }} (-Rp {{ number_format($pemesanan->diskon, 0, ',', '.') }})
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            @php
                $metodeTersedia = $wisata->daftarMetodePembayaran();
                $selectedMetode = old('metode_pembayaran', $pemesanan->metode_pembayaran ?? '');
                $formAction = $pemesanan ? route('pemesanan.pay.process', $pemesanan) : route('pemesanan.checkout.process');
            @endphp

            <!-- FORMULIR PEMESANAN TIKET + PILIH METODE PEMBAYARAN & UPLOAD BUKTI -->
            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6 sm:p-8">
                <form id="form-pemesanan-tiket"
                      action="{{ $formAction }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf

                    @if (!$pemesanan)
                        <input type="hidden" name="checkout_token" value="{{ old('checkout_token', $checkoutToken) }}">
                        <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                        <input type="hidden" name="tanggal_kunjungan" value="{{ $tanggalKunjungan }}">
                        <input type="hidden" name="jumlah_tiket" value="{{ $jumlahTiket }}">

                        <div class="space-y-5">
                            <h3 class="text-base font-bold text-gray-900 font-brand pb-2 border-b border-gray-100">
                                1. Data Pemesan
                            </h3>

                            <div>
                                <label for="nama_pemesan" class="block text-sm font-semibold text-gray-700">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_pemesan" id="nama_pemesan" required minlength="2"
                                       pattern="[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ .,'-]*"
                                       title="Nama pemesan tidak boleh diawali angka dan hanya boleh berisi huruf, spasi, serta tanda baca nama yang wajar."
                                       value="{{ old('nama_pemesan', auth()->user()->name) }}"
                                       class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-[#13357B] focus:ring-[#13357B] sm:text-sm">
                                <p class="mt-1 text-[11px] text-gray-500">Wajib diisi nama asli pemesan (tidak boleh diawali angka).</p>
                                @error('nama_pemesan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email_pemesan" class="block text-sm font-semibold text-gray-700">
                                    Email (@gmail.com) <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email_pemesan" id="email_pemesan" required
                                       pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
                                       title="Email wajib menggunakan domain @gmail.com (contoh: pengguna@gmail.com)."
                                       placeholder="contoh@gmail.com"
                                       value="{{ old('email_pemesan', auth()->user()->email) }}"
                                       class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-[#13357B] focus:ring-[#13357B] sm:text-sm">
                                <p class="mt-1 text-[11px] text-gray-500">Email wajib menggunakan domain @gmail.com.</p>
                                @error('email_pemesan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="no_telepon" class="block text-sm font-semibold text-gray-700">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                    <span class="text-xs text-rose-600 font-bold">(12-13 digit angka aktif)</span>
                                </label>
                                <input type="text" name="no_telepon" id="no_telepon" required
                                       minlength="12" maxlength="13"
                                       pattern="(08[1-9][0-9]{9,10}|628[1-9][0-9]{8,9})"
                                       title="Nomor telepon harus 12-13 digit angka valid (contoh: 081234567890) dan bukan angka berulang."
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
                                       placeholder="Contoh: 081234567890 (12 atau 13 digit)"
                                       value="{{ old('no_telepon', auth()->user()->no_telepon ?? '') }}"
                                       class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-[#13357B] focus:ring-[#13357B] sm:text-sm">
                                <p class="mt-1 text-[11px] text-gray-500">Nomor HP aktif Anda (12-13 digit, misal 081234567890), bukan angka berulang seperti 1111111111111.</p>
                                @error('no_telepon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="alamat" class="block text-sm font-semibold text-gray-700">
                                    Alamat Lengkap <span class="text-red-500">*</span>
                                </label>
                                <textarea name="alamat" id="alamat" rows="3" required
                                          placeholder="Masukkan alamat lengkap Anda..."
                                          class="mt-1.5 block w-full rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-[#13357B] focus:ring-[#13357B] sm:text-sm">{{ old('alamat', auth()->user()->alamat ?? '') }}</textarea>
                                @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="kode_promo" class="block text-sm font-semibold text-gray-700">
                                    Kode Promo / Kupon (Opsional)
                                </label>
                                <input type="text" name="kode_promo" id="kode_promo"
                                       value="{{ old('kode_promo') }}"
                                       placeholder="Masukkan kode promo jika ada (contoh: LIBURAN20)"
                                       class="mt-1.5 block w-full uppercase font-mono rounded-xl border-gray-300 bg-white text-gray-800 shadow-sm focus:border-[#13357B] focus:ring-[#13357B] sm:text-sm">
                                @error('kode_promo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @else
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
                    @endif

                    @if ($pemesanan)
                        <!-- BAGIAN METODE PEMBAYARAN & UPLOAD BUKTI PEMBAYARAN (LANGKAH 2) -->
                        <div class="space-y-4 pt-4 border-t border-gray-100">
                            <h3 class="text-base font-bold text-gray-900 font-brand">
                                Pilih Metode Pembayaran &amp; Upload Bukti
                            </h3>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Metode Pembayaran Tersedia <span class="text-red-500">*</span>
                                </label>

                                <div class="grid grid-cols-1 gap-3">
                                    @foreach ($metodeTersedia as $m)
                                        @php
                                            $valString = trim($m['nama']) . ' (' . trim($m['nomor']) . ')';
                                        @endphp
                                        <label class="flex items-start space-x-3 p-4 border border-gray-200 rounded-xl cursor-pointer bg-gray-50/50 hover:bg-blue-50/50 hover:border-[#13357B]/40 transition">
                                            <input type="radio" name="metode_pembayaran" value="{{ $valString }}"
                                                   {{ $selectedMetode === $valString ? 'checked' : '' }}
                                                   class="mt-1 text-[#13357B] focus:ring-[#13357B] metode-radio">
                                            <div class="flex-1">
                                                <span class="block text-sm font-bold text-gray-900">{{ $m['nama'] }}</span>
                                                <span class="block text-xs font-mono text-[#13357B] mt-0.5">{{ $m['nomor'] }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('metode_pembayaran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bukti_pembayaran" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Upload Foto Bukti Pembayaran <span class="text-red-500">*</span>
                                    <span class="text-xs font-normal text-gray-500">(Wajib saat klik Bayar Sekarang)</span>
                                </label>
                                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="block w-full text-xs text-gray-600 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#13357B] file:text-white hover:file:bg-blue-900 file:cursor-pointer">
                                <p class="mt-1 text-[11px] text-gray-500">Format: JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).</p>
                                @error('bukti_pembayaran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                                <div id="preview-bukti-wrapper" class="hidden mt-3">
                                    <p class="text-xs font-semibold text-gray-600 mb-1">Pratinjau Bukti Pembayaran:</p>
                                    <img id="preview-bukti-img" src="" alt="Pratinjau Bukti Pembayaran"
                                         class="h-44 w-auto rounded-xl border border-gray-200 shadow-sm object-contain bg-slate-50 p-1">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-5 border-t border-gray-100">
                        <a href="{{ $pemesanan ? route('wisatawan.dashboard') : route('wisata.show', $wisata) }}"
                           class="w-full sm:w-auto text-center px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-full transition">
                            {{ $pemesanan ? 'Keluar' : 'Batal' }}
                        </a>

                        @if ($pemesanan)
                            <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">

                                <button type="submit" name="action" value="bayar" id="btn-bayar-sekarang"
                                        class="w-full sm:w-auto px-7 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-sm font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                    Bayar Sekarang
                                </button>
                            </div>
                        @else
                            <button type="submit"
                                    class="w-full sm:w-auto px-7 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-sm font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
                                Lanjutkan Pembayaran &rarr;
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Jika pengguna menekan tombol Back pada browser dari cache bfcache, muat ulang agar token formulir tetap sinkron
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        const nameInput = document.getElementById('nama_pemesan');
        if (nameInput) {
            const validateName = () => {
                const val = nameInput.value.trim();
                if (!val) {
                    nameInput.setCustomValidity('');
                    return;
                }
                if (/^[0-9]/.test(val)) {
                    nameInput.setCustomValidity('Nama pemesan tidak boleh diawali dengan angka.');
                    return;
                }
                if (!/^[\p{L}][\p{L}\s.'\-,]*$/u.test(val)) {
                    nameInput.setCustomValidity('Nama pemesan hanya boleh berisi huruf asli, spasi, dan tanda baca nama yang wajar.');
                    return;
                }
                nameInput.setCustomValidity('');
            };
            nameInput.addEventListener('input', validateName);
            validateName();
        }

        const phoneInput = document.getElementById('no_telepon');
        if (phoneInput) {
            const validatePhone = () => {
                const val = phoneInput.value.trim();
                if (!val) {
                    phoneInput.setCustomValidity('');
                    return;
                }
                const uniqueCount = new Set(val.split('')).size;
                const asc = '01234567890123456789';
                const desc = '98765432109876543210';
                if (uniqueCount < 4 || /(\d)\1{5,}/.test(val) || asc.includes(val) || desc.includes(val)) {
                    phoneInput.setCustomValidity('Nomor telepon tidak boleh berupa angka berulang atau deret tidak wajar.');
                } else {
                    phoneInput.setCustomValidity('');
                }
            };
            phoneInput.addEventListener('input', validatePhone);
            validatePhone();
        }

        const buktiInput = document.getElementById('bukti_pembayaran');
        const previewWrapper = document.getElementById('preview-bukti-wrapper');
        const previewImg = document.getElementById('preview-bukti-img');
        if (buktiInput && previewWrapper && previewImg) {
            buktiInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) {
                    previewWrapper.classList.add('hidden');
                    previewImg.src = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewWrapper.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        const radios = document.querySelectorAll('.metode-radio');
        const btnBayarNanti = document.getElementById('btn-bayar-nanti');
        const btnBayarSekarang = document.getElementById('btn-bayar-sekarang');

        if (btnBayarNanti) {
            btnBayarNanti.addEventListener('click', function () {
                radios.forEach((r) => r.required = false);
                if (buktiInput) buktiInput.required = false;
            });
        }

        if (btnBayarSekarang) {
            btnBayarSekarang.addEventListener('click', function () {
                if (radios.length > 0) radios[0].required = true;
                if (buktiInput) buktiInput.required = true;
            });
        }
    });
    </script>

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
                    window.location.href = "{{ route('wisatawan.dashboard') }}";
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
