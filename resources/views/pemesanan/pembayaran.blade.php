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
                        <!-- BAGIAN METODE PEMBAYARAN & UPLOAD BUKTI PEMBAYARAN (LANGKAH 2 - DINAMIS BERTAHAP) -->
                        <div class="space-y-5 pt-4 border-t border-gray-100">
                            <h3 class="text-base font-bold text-gray-900 font-brand">
                                Pilih Metode Pembayaran &amp; Upload Bukti
                            </h3>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Metode Pembayaran Tersedia <span class="text-red-500">*</span>
                                </label>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="metode-list">
                                    @foreach ($metodeTersedia as $m)
                                        @php
                                            $namaMetode = trim($m['nama']);
                                            $nomorMetode = trim($m['nomor']);
                                            $valString = $namaMetode . ' (' . $nomorMetode . ')';
                                            $isQris = stripos($namaMetode, 'qris') !== false;
                                        @endphp
                                        <label class="metode-card flex items-center space-x-3 p-4 border rounded-xl cursor-pointer transition {{ $selectedMetode === $valString ? 'bg-blue-50/70 border-[#13357B] ring-1 ring-[#13357B]' : 'border-gray-200 bg-gray-50/50 hover:bg-blue-50/50 hover:border-[#13357B]/40' }}">
                                            <input type="radio" name="metode_pembayaran" value="{{ $valString }}"
                                                   data-nama="{{ $namaMetode }}"
                                                   data-nomor="{{ $nomorMetode }}"
                                                   data-is-qris="{{ $isQris ? '1' : '0' }}"
                                                   {{ $selectedMetode === $valString ? 'checked' : '' }}
                                                   class="text-[#13357B] focus:ring-[#13357B] metode-radio">
                                            <div class="flex-1 flex items-center justify-between gap-2">
                                                <span class="block text-sm font-bold text-gray-900">{{ $namaMetode }}</span>
                                                <i class="fas {{ $isQris ? 'fa-qrcode' : 'fa-university' }} text-[#13357B]/70 text-sm"></i>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('metode_pembayaran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kotak Instruksi Detail Tujuan Pembayaran (Dinamis saat metode dipilih) -->
                            <div id="detail-pembayaran-box"
                                 class="{{ $selectedMetode ? '' : 'hidden' }} p-5 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3">
                                <div class="flex items-center justify-between gap-2 border-b border-blue-200/70 pb-2.5">
                                    <div>
                                        <p class="text-[11px] uppercase font-bold tracking-wider text-[#13357B]">
                                            Instruksi Tujuan Pembayaran
                                        </p>
                                        <h4 id="detail-metode-nama" class="text-base font-extrabold text-gray-900 font-brand"></h4>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-emerald-700 border border-emerald-200 shadow-sm">
                                        Total: Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Detail Rekening / Nomor Tujuan (Non-QRIS) -->
                                <div id="detail-non-qris" class="hidden space-y-2.5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 bg-white rounded-xl border border-blue-100 shadow-sm">
                                        <div class="space-y-0.5">
                                            <p class="text-[11px] uppercase font-semibold text-gray-400">Nomor Rekening / Tujuan</p>
                                            <p id="detail-nomor-tujuan" class="text-base font-mono font-extrabold text-[#13357B]"></p>
                                            <p id="detail-atas-nama" class="text-xs font-semibold text-gray-600 hidden"></p>
                                        </div>
                                        <button type="button" id="btn-salin-nomor"
                                                class="px-4 py-2 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow-sm transition inline-flex items-center justify-center gap-1.5 shrink-0">
                                            <i class="far fa-copy"></i>
                                            <span id="label-salin-nomor">Salin Nomor</span>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-600">
                                        Silakan transfer sesuai total tagihan ke nomor tujuan di atas, lalu unggah foto bukti transfer pada formulir di bawah ini.
                                    </p>
                                </div>

                                <!-- Detail Kode QRIS (QRIS) -->
                                <div id="detail-qris" class="hidden flex-col items-center text-center space-y-2.5 py-2">
                                    <div id="qris-qrcode-box" class="p-3 bg-white rounded-2xl border border-blue-200 shadow-sm inline-block"></div>
                                    <p id="detail-qris-info" class="text-xs font-semibold text-[#13357B]"></p>
                                    <p class="text-xs text-gray-600 max-w-md">
                                        Pindai kode QRIS di atas melalui aplikasi e-wallet atau mobile banking Anda, lalu unggah foto bukti pembayaran di bawah ini.
                                    </p>
                                </div>
                            </div>

                            <!-- Bagian Upload Foto Bukti Pembayaran (Muncul setelah metode dipilih) -->
                            <div id="upload-bukti-section" class="{{ $selectedMetode ? '' : 'hidden' }} pt-2">
                                <label for="bukti_pembayaran" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Upload Foto Bukti Pembayaran <span class="text-red-500">*</span>
                                    <span class="text-xs font-normal text-gray-500">(Wajib saat klik Bayar Sekarang)</span>
                                </label>
                                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       {{ $selectedMetode ? 'required' : '' }}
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
                                        {{ $selectedMetode ? '' : 'disabled' }}
                                        class="w-full sm:w-auto px-7 py-2.5 bg-[#13357B] hover:bg-blue-900 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-bold rounded-full shadow-md transition font-brand uppercase tracking-wider">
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
        const btnBayarSekarang = document.getElementById('btn-bayar-sekarang');
        const detailBox = document.getElementById('detail-pembayaran-box');
        const detailNama = document.getElementById('detail-metode-nama');
        const detailNonQris = document.getElementById('detail-non-qris');
        const detailNomorTujuan = document.getElementById('detail-nomor-tujuan');
        const detailAtasNama = document.getElementById('detail-atas-nama');
        const detailQris = document.getElementById('detail-qris');
        const qrisQrBox = document.getElementById('qris-qrcode-box');
        const detailQrisInfo = document.getElementById('detail-qris-info');
        const uploadBuktiSection = document.getElementById('upload-bukti-section');
        const btnSalinNomor = document.getElementById('btn-salin-nomor');
        const labelSalinNomor = document.getElementById('label-salin-nomor');

        let currentCopyNumber = '';

        function parseNomorDanPemilik(rawNomor) {
            const text = (rawNomor || '').trim();
            const matchAn = text.match(/^(.*?)\s+(a\/n\.?\s+.+)$/i);
            let nomorBagian = matchAn ? matchAn[1].trim() : text;
            const pemilikBagian = matchAn ? matchAn[2].trim() : '';

            nomorBagian = nomorBagian.replace(/^Rek\s*:\s*/i, '').trim();
            const copyableMatch = nomorBagian.match(/[0-9][0-9\-\s]{4,}/);
            const copyable = copyableMatch ? copyableMatch[0].replace(/\s+/g, '') : nomorBagian;

            return {
                displayNomor: nomorBagian || text,
                pemilik: pemilikBagian,
                copyable: copyable,
            };
        }

        function updateMetodeSelection(radio) {
            if (!radio) return;

            document.querySelectorAll('.metode-card').forEach((card) => {
                card.classList.remove('bg-blue-50/70', 'border-[#13357B]', 'ring-1', 'ring-[#13357B]');
                card.classList.add('border-gray-200', 'bg-gray-50/50');
            });
            const activeCard = radio.closest('.metode-card');
            if (activeCard) {
                activeCard.classList.remove('border-gray-200', 'bg-gray-50/50');
                activeCard.classList.add('bg-blue-50/70', 'border-[#13357B]', 'ring-1', 'ring-[#13357B]');
            }

            const nama = radio.dataset.nama || '';
            const nomor = radio.dataset.nomor || '';
            const isQris = radio.dataset.isQris === '1';

            if (detailNama) detailNama.textContent = nama;
            if (detailBox) detailBox.classList.remove('hidden');

            if (isQris) {
                if (detailNonQris) detailNonQris.classList.add('hidden');
                if (detailQris) {
                    detailQris.classList.remove('hidden');
                    detailQris.classList.add('flex');
                }
                if (detailQrisInfo) detailQrisInfo.textContent = nomor;
                if (qrisQrBox) {
                    qrisQrBox.innerHTML = '';
                    const qrPayload = 'QRIS|' + nama + '|' + nomor + '|Rp{{ (int) $totalHarga }}';
                    if (typeof QRCode !== 'undefined') {
                        new QRCode(qrisQrBox, {
                            text: qrPayload,
                            width: 176,
                            height: 176,
                            colorDark: '#13357B',
                            colorLight: '#ffffff',
                            correctLevel: QRCode.CorrectLevel.M,
                        });
                    } else {
                        qrisQrBox.textContent = nomor;
                    }
                }
            } else {
                if (detailQris) {
                    detailQris.classList.add('hidden');
                    detailQris.classList.remove('flex');
                }
                if (detailNonQris) detailNonQris.classList.remove('hidden');

                const parsed = parseNomorDanPemilik(nomor);
                currentCopyNumber = parsed.copyable;
                if (detailNomorTujuan) detailNomorTujuan.textContent = parsed.displayNomor;
                if (detailAtasNama) {
                    if (parsed.pemilik) {
                        detailAtasNama.textContent = parsed.pemilik;
                        detailAtasNama.classList.remove('hidden');
                    } else {
                        detailAtasNama.textContent = '';
                        detailAtasNama.classList.add('hidden');
                    }
                }
                if (labelSalinNomor) labelSalinNomor.textContent = 'Salin Nomor';
            }

            if (uploadBuktiSection) uploadBuktiSection.classList.remove('hidden');
            if (radios.length > 0) radios[0].required = true;
            if (buktiInput) buktiInput.required = true;
            if (btnBayarSekarang) btnBayarSekarang.disabled = false;
        }

        radios.forEach((radio) => {
            radio.addEventListener('change', function () {
                if (this.checked) {
                    updateMetodeSelection(this);
                }
            });
            if (radio.checked) {
                updateMetodeSelection(radio);
            }
        });

        if (btnSalinNomor) {
            btnSalinNomor.addEventListener('click', function () {
                if (!currentCopyNumber) return;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(currentCopyNumber).then(() => {
                        if (labelSalinNomor) {
                            labelSalinNomor.textContent = 'Tersalin!';
                            setTimeout(() => {
                                labelSalinNomor.textContent = 'Salin Nomor';
                            }, 2000);
                        }
                    });
                }
            });
        }
    });
    </script>

    @if ($pemesanan)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    @endif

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
