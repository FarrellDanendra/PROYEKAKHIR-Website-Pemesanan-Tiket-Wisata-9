<!-- CDN Leaflet CSS & JS untuk Peta Lokasi Otomatis (Gratis, tanpa API Key) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="space-y-6">
    <!-- Nama Destinasi Wisata -->
    <div>
        <label for="nama" class="block text-sm font-semibold text-slate-700">
            Nama Destinasi Wisata <span class="text-red-500">*</span>
        </label>
        <input type="text" name="nama" id="nama"
               value="{{ old('nama', $wisata->nama ?? '') }}"
               placeholder="Contoh: Pantai Indah Sepanjang"
               class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
        @error('nama')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Kategori Wisata -->
    <div>
        <label for="kategori_wisata_id" class="block text-sm font-semibold text-slate-700">
            Kategori Wisata <span class="text-red-500">*</span>
        </label>
        <select name="kategori_wisata_id" id="kategori_wisata_id"
                class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ old('kategori_wisata_id', $wisata->kategori_wisata_id ?? '') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        @error('kategori_wisata_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Harga Tiket Masuk -->
    <div>
        <label for="harga_tiket" class="block text-sm font-semibold text-slate-700">
            Harga Tiket Masuk (Rp) <span class="text-red-500">*</span>
        </label>
        <input type="number" step="1" min="1" name="harga_tiket" id="harga_tiket" required
               value="{{ old('harga_tiket', isset($wisata) && $wisata->harga_tiket !== null ? (int) $wisata->harga_tiket : '') }}"
               placeholder="25000"
               class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
        @error('harga_tiket')
            <p class="mt-1 text-sm text-red-600 server-wisata-error" data-for="harga_tiket">{{ $message }}</p>
        @enderror
        <p id="error-harga_tiket" class="mt-1 text-sm text-red-600 hidden"></p>
    </div>

    <!-- FITUR METODE PEMBAYARAN DINAMIS -->
    @php
        $existingMetode = old('metode_nama')
            ? collect(old('metode_nama'))->map(fn($nama, $idx) => ['nama' => $nama, 'nomor' => old('metode_nomor')[$idx] ?? ''])->toArray()
            : (isset($wisata) && is_array($wisata->metode_pembayaran) && count($wisata->metode_pembayaran) > 0
                ? $wisata->metode_pembayaran
                : [['nama' => 'Transfer Bank (BCA)', 'nomor' => '1234567890 a/n Pengelola']]);
    @endphp
    <div class="p-5 bg-slate-50 rounded-xl border border-slate-200 space-y-4"
         x-data="{
            metodes: {{ json_encode($existingMetode) }},
            tambahMetode() {
                this.metodes.push({ nama: '', nomor: '' });
            },
            hapusMetode(index) {
                if (this.metodes.length > 1) {
                    this.metodes.splice(index, 1);
                } else {
                    alert('Minimal harus ada 1 metode pembayaran!');
                }
            }
         }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <label class="block text-sm font-bold text-slate-800">
                    Metode Pembayaran Tiket Wisata Ini <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-slate-500">
                    Tentukan rekening / e-wallet / metode pembayaran untuk destinasi ini (minimal 1).
                </p>
            </div>
            <button type="button" @click="tambahMetode()"
                    class="px-3.5 py-2 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-semibold rounded-lg shadow-sm flex items-center gap-1.5 shrink-0 transition">
                <i class="fas fa-plus"></i> Tambahkan Metode Pembayaran
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(m, index) in metodes" :key="index">
                <div class="flex flex-col sm:flex-row items-center gap-3 p-3.5 bg-white rounded-xl border border-slate-200 shadow-sm">
                    <div class="w-full sm:w-1/2">
                        <label class="block text-[11px] font-semibold text-slate-600">Nama Metode / Bank</label>
                        <input type="text" name="metode_nama[]" x-model="m.nama" required
                               placeholder="Contoh: BCA / DANA / QRIS / Mandiri"
                               class="mt-1 block w-full rounded-lg border-slate-300 bg-white text-slate-800 text-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                    </div>
                    <div class="w-full sm:w-1/2">
                        <label class="block text-[11px] font-semibold text-slate-600">Nomor Rekening / No. HP / Atas Nama</label>
                        <input type="text" name="metode_nomor[]" x-model="m.nomor" required
                               placeholder="Contoh: 1234567890 a/n Farrell"
                               class="mt-1 block w-full rounded-lg border-slate-300 bg-white text-slate-800 text-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                    </div>
                    <div class="pt-2 sm:pt-4">
                        <button type="button" @click="hapusMetode(index)"
                                class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition"
                                title="Hapus metode ini">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>
        @error('metode_nama') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        @error('metode_nomor') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Lokasi Wisata & PETA INTERAKTIF GMAPS / OPENSTREETMAP -->
    <div class="space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
            <label for="lokasi" class="block text-sm font-semibold text-slate-700">
                Lokasi Wisata <span class="text-red-500">*</span>
            </label>
            <span class="text-xs text-[#1C3FAA] font-semibold">
                <i class="fas fa-map-pin mr-1"></i> Klik pada peta di bawah untuk mengisi alamat otomatis
            </span>
        </div>

        <div class="flex gap-2">
            <input type="text" name="lokasi" id="lokasi"
                   value="{{ old('lokasi', $wisata->lokasi ?? '') }}"
                   placeholder="Ketik lokasi atau klik peta di bawah..."
                   class="block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
            <button type="button" id="btn-cari-lokasi"
                    class="px-4 py-2 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-semibold rounded-xl shrink-0 transition">
                Cari di Peta
            </button>
        </div>
        @error('lokasi')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div id="map-picker" class="w-full h-64 rounded-xl border border-slate-300 overflow-hidden shadow-inner z-0"></div>
    </div>

    <!-- Jam Operasional (Pemilih Waktu Otomatis Jam Buka & Jam Tutup) -->
    @php
        $jamBukaDefault = '';
        $jamTutupDefault = '';
        $rawJamOperasional = old('jam_operasional', $wisata->jam_operasional ?? '');
        if (is_string($rawJamOperasional) && preg_match('/^\s*([01]?\d|2[0-3]):([0-5]\d)\s*-\s*([01]?\d|2[0-3]):([0-5]\d)/', $rawJamOperasional, $jamMatch)) {
            $jamBukaDefault = str_pad($jamMatch[1], 2, '0', STR_PAD_LEFT) . ':' . $jamMatch[2];
            $jamTutupDefault = str_pad($jamMatch[3], 2, '0', STR_PAD_LEFT) . ':' . $jamMatch[4];
        }
        $jamBukaVal = old('jam_buka', $jamBukaDefault);
        $jamTutupVal = old('jam_tutup', $jamTutupDefault);
    @endphp
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jam Operasional <span class="text-red-500">*</span>
        </label>
        <input type="hidden" name="jam_operasional" id="jam_operasional" value="{{ $rawJamOperasional }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="jam_buka" class="block text-xs font-medium text-slate-600">
                    Jam Buka <span class="text-red-500">*</span>
                </label>
                <input type="time" name="jam_buka" id="jam_buka" required
                       value="{{ $jamBukaVal }}"
                       class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
                @error('jam_buka')
                    <p class="mt-1 text-xs text-red-600 server-wisata-error" data-for="jam_buka">{{ $message }}</p>
                @enderror
                <p id="error-jam_buka" class="mt-1 text-xs text-red-600 hidden"></p>
            </div>

            <div>
                <label for="jam_tutup" class="block text-xs font-medium text-slate-600">
                    Jam Tutup <span class="text-red-500">*</span>
                </label>
                <input type="time" name="jam_tutup" id="jam_tutup" required
                       value="{{ $jamTutupVal }}"
                       class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
                @error('jam_tutup')
                    <p class="mt-1 text-xs text-red-600 server-wisata-error" data-for="jam_tutup">{{ $message }}</p>
                @enderror
                <p id="error-jam_tutup" class="mt-1 text-xs text-red-600 hidden"></p>
            </div>
        </div>
        <p class="mt-1.5 text-xs text-slate-500">Pilih jam buka dan jam tutup destinasi (otomatis tersimpan dalam format HH:MM - HH:MM WIB).</p>
        @error('jam_operasional')
            <p class="mt-1 text-sm text-red-600 server-wisata-error" data-for="jam_operasional">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status Buka & Tanggal Tutup -->
    <div class="p-5 bg-slate-50 rounded-xl space-y-4 border border-slate-200">
        <h4 class="text-sm font-bold text-slate-800">Jadwal Operasional</h4>

        <div class="flex items-center">
            <input type="checkbox" name="status_buka" id="status_buka" value="1"
                   {{ old('status_buka', isset($wisata) ? $wisata->status_buka : true) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-slate-300 text-[#1C3FAA] focus:ring-[#1C3FAA]">
            <label for="status_buka" class="ml-2 block text-sm font-medium text-slate-700">
                Destinasi Wisata Buka Secara Umum
            </label>
        </div>
        @error('status_buka')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div>
            <label for="tanggal_buka" class="block text-sm font-semibold text-slate-700">
                Tanggal Buka Operasional <span class="text-xs font-normal text-slate-500">(Wajib jika status buka aktif, mulai hari ini)</span>
            </label>
            <input type="date" name="tanggal_buka" id="tanggal_buka"
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_buka', isset($wisata->tanggal_buka) && $wisata->tanggal_buka ? $wisata->tanggal_buka->format('Y-m-d') : date('Y-m-d')) }}"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
            @error('tanggal_buka')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-3 border-t border-slate-200">
            <label class="block text-sm font-semibold text-rose-600 mb-1">
                Tutup Sementara pada Rentang Tanggal Tertentu (Opsional)
            </label>
            <p class="text-xs text-slate-500 mb-2">
                Jika diisi, tanggal harus dimulai dari hari ini atau setelahnya. Tiket paid/pending pada tanggal tersebut otomatis direfund.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_tutup_mulai" class="block text-xs font-medium text-slate-600">Mulai Tutup</label>
                    <input type="date" name="tanggal_tutup_mulai" id="tanggal_tutup_mulai"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal_tutup_mulai', isset($wisata->tanggal_tutup_mulai) && $wisata->tanggal_tutup_mulai ? $wisata->tanggal_tutup_mulai->format('Y-m-d') : '') }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
                    @error('tanggal_tutup_mulai') <p class="text-xs text-red-600 server-wisata-error" data-for="tanggal_tutup_mulai">{{ $message }}</p> @enderror
                    <p id="error-tanggal_tutup_mulai" class="mt-1 text-xs text-red-600 hidden"></p>
                </div>
                <div>
                    <label for="tanggal_tutup_selesai" class="block text-xs font-medium text-slate-600">Sampai Tanggal</label>
                    <input type="date" name="tanggal_tutup_selesai" id="tanggal_tutup_selesai"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal_tutup_selesai', isset($wisata->tanggal_tutup_selesai) && $wisata->tanggal_tutup_selesai ? $wisata->tanggal_tutup_selesai->format('Y-m-d') : '') }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
                    @error('tanggal_tutup_selesai') <p class="text-xs text-red-600 server-wisata-error" data-for="tanggal_tutup_selesai">{{ $message }}</p> @enderror
                    <p id="error-tanggal_tutup_selesai" class="mt-1 text-xs text-red-600 hidden"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Fasilitas & Fasilitas Lainnya -->
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Fasilitas yang Tersedia
        </label>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            @php
                $fasilitasTerpilih = old('fasilitas', isset($wisata) ? $wisata->fasilitas->pluck('id')->toArray() : []);
            @endphp
            @foreach ($fasilitas as $f)
                <label class="flex items-center space-x-2 p-2.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-blue-50/50 transition">
                    <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}"
                           {{ in_array($f->id, $fasilitasTerpilih) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-[#1C3FAA] focus:ring-[#1C3FAA]">
                    <span class="text-sm text-slate-700">{{ $f->nama }}</span>
                </label>
            @endforeach
        </div>
        @error('fasilitas')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-4">
            <label for="fasilitas_lainnya" class="block text-sm font-semibold text-slate-700">
                Fasilitas Lainnya (Opsional)
            </label>
            <input type="text" name="fasilitas_lainnya" id="fasilitas_lainnya"
                   value="{{ old('fasilitas_lainnya') }}"
                   placeholder="Tulis fasilitas baru, pisahkan dengan koma jika lebih dari satu (contoh: Kolam Renang, Gazebo VIP)"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">
            <p class="mt-1 text-xs text-slate-500">Fasilitas yang belum terdaftar di atas dapat Anda ketik langsung di sini.</p>
            @error('fasilitas_lainnya')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Foto Wisata -->
    <div>
        <label for="gambar" class="block text-sm font-semibold text-slate-700">
            Foto / Banner Wisata
        </label>
        @if (isset($wisata) && $wisata->gambar)
            @php
                $formImgSrc = \Illuminate\Support\Str::startsWith($wisata->gambar, ['data:', 'http://', 'https://'])
                    ? $wisata->gambar
                    : asset('storage/' . $wisata->gambar);
            @endphp
            <div class="my-2">
                <img src="{{ $formImgSrc }}" alt="{{ $wisata->nama }}" class="h-32 w-auto object-cover rounded-xl border border-slate-200">
            </div>
        @endif
        <input type="file" name="gambar" id="gambar" accept="image/*"
               class="mt-1.5 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#1C3FAA] hover:file:bg-blue-100">
        @error('gambar')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Deskripsi Wisata -->
    <div>
        <label for="deskripsi" class="block text-sm font-semibold text-slate-700">
            Deskripsi Wisata <span class="text-red-500">*</span>
        </label>
        <textarea name="deskripsi" id="deskripsi" rows="4"
                  placeholder="Ceritakan keindahan dan keunikan destinasi ini..."
                  class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA] sm:text-sm">{{ old('deskripsi', $wisata->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tombol Aksi -->
    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
        <a href="{{ route('wisata.manage') }}" class="px-5 py-2.5 border border-slate-300 text-sm font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition">
            Batal
        </a>
        <button type="submit" class="px-6 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            Simpan Destinasi
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const todayStr = "{{ date('Y-m-d') }}";
    const hargaInput = document.getElementById('harga_tiket');
    const jamBukaInput = document.getElementById('jam_buka');
    const jamTutupInput = document.getElementById('jam_tutup');
    const jamOperasionalHidden = document.getElementById('jam_operasional');
    const tglMulai = document.getElementById('tanggal_tutup_mulai');
    const tglSelesai = document.getElementById('tanggal_tutup_selesai');
    const wisataForm = hargaInput ? hargaInput.closest('form') : null;

    function setWisataFieldError(inputEl, message) {
        if (!inputEl) return true;
        const errEl = document.getElementById('error-' + inputEl.id);
        const serverErr = wisataForm ? wisataForm.querySelector('.server-wisata-error[data-for="' + inputEl.id + '"]') : null;
        if (serverErr) serverErr.classList.add('hidden');

        if (message) {
            inputEl.setCustomValidity(message);
            if (errEl) {
                errEl.textContent = message;
                errEl.classList.remove('hidden');
            }
            return false;
        }

        inputEl.setCustomValidity('');
        if (errEl) {
            errEl.textContent = '';
            errEl.classList.add('hidden');
        }
        return true;
    }

    function validateHargaTiket() {
        if (!hargaInput) return true;
        const raw = hargaInput.value.trim();
        if (!raw) {
            return setWisataFieldError(hargaInput, 'Harga Tiket Masuk wajib diisi.');
        }
        if (!/^[1-9][0-9]*$/.test(raw)) {
            return setWisataFieldError(hargaInput, 'Harga Tiket Masuk harus berupa angka bulat positif yang lebih dari 0.');
        }
        return setWisataFieldError(hargaInput, '');
    }

    function validateJamOperasional() {
        if (!jamBukaInput || !jamTutupInput) return true;
        const buka = jamBukaInput.value.trim();
        const tutup = jamTutupInput.value.trim();

        let okBuka = true;
        let okTutup = true;

        if (!buka) {
            okBuka = setWisataFieldError(jamBukaInput, 'Jam Buka wajib diisi.');
        } else {
            okBuka = setWisataFieldError(jamBukaInput, '');
        }

        if (!tutup) {
            okTutup = setWisataFieldError(jamTutupInput, 'Jam Tutup wajib diisi.');
        } else if (buka && tutup <= buka) {
            okTutup = setWisataFieldError(jamTutupInput, 'Jam Tutup tidak boleh lebih awal atau sama dengan Jam Buka.');
        } else {
            okTutup = setWisataFieldError(jamTutupInput, '');
        }

        if (jamOperasionalHidden) {
            jamOperasionalHidden.value = (okBuka && okTutup && buka && tutup) ? `${buka} - ${tutup} WIB` : '';
        }

        return okBuka && okTutup;
    }

    function validateTanggalTutup() {
        if (!tglMulai || !tglSelesai) return true;
        const mulai = tglMulai.value.trim();
        const selesai = tglSelesai.value.trim();
        const minDate = mulai && mulai > todayStr ? mulai : todayStr;
        tglSelesai.min = minDate;

        let okMulai = true;
        let okSelesai = true;

        if (!mulai && !selesai) {
            okMulai = setWisataFieldError(tglMulai, '');
            okSelesai = setWisataFieldError(tglSelesai, '');
            return true;
        }

        if (!mulai && selesai) {
            okMulai = setWisataFieldError(tglMulai, 'Tanggal Mulai Tutup wajib diisi jika Sampai Tanggal diisi.');
        } else if (mulai && mulai < todayStr) {
            okMulai = setWisataFieldError(tglMulai, 'Tanggal Mulai Tutup tidak boleh sebelum hari ini.');
        } else {
            okMulai = setWisataFieldError(tglMulai, '');
        }

        if (mulai && !selesai) {
            okSelesai = setWisataFieldError(tglSelesai, 'Sampai Tanggal wajib diisi jika Tanggal Mulai Tutup diisi.');
        } else if (selesai && selesai < todayStr) {
            okSelesai = setWisataFieldError(tglSelesai, 'Sampai Tanggal tidak boleh sebelum hari ini.');
        } else if (mulai && selesai && selesai < mulai) {
            okSelesai = setWisataFieldError(tglSelesai, 'Sampai Tanggal tidak boleh lebih awal dari Tanggal Mulai Tutup.');
        } else {
            okSelesai = setWisataFieldError(tglSelesai, '');
        }

        return okMulai && okSelesai;
    }

    if (hargaInput) {
        hargaInput.addEventListener('input', validateHargaTiket);
        hargaInput.addEventListener('blur', validateHargaTiket);
    }

    if (jamBukaInput && jamTutupInput) {
        jamBukaInput.addEventListener('change', validateJamOperasional);
        jamBukaInput.addEventListener('blur', validateJamOperasional);
        jamTutupInput.addEventListener('change', validateJamOperasional);
        jamTutupInput.addEventListener('blur', validateJamOperasional);
        if (jamBukaInput.value && jamTutupInput.value && jamOperasionalHidden) {
            jamOperasionalHidden.value = `${jamBukaInput.value} - ${jamTutupInput.value} WIB`;
        }
    }

    if (tglMulai && tglSelesai) {
        tglMulai.addEventListener('change', validateTanggalTutup);
        tglSelesai.addEventListener('change', validateTanggalTutup);
        const minDate = tglMulai.value && tglMulai.value > todayStr ? tglMulai.value : todayStr;
        tglSelesai.min = minDate;
    }

    if (wisataForm) {
        wisataForm.addEventListener('submit', function (e) {
            const okHarga = validateHargaTiket();
            const okJam = validateJamOperasional();
            const okTgl = validateTanggalTutup();
            if (!okHarga || !okJam || !okTgl) {
                e.preventDefault();
                if (!okHarga && hargaInput) hargaInput.focus();
                else if (!okJam && jamBukaInput && !jamBukaInput.checkValidity()) jamBukaInput.focus();
                else if (!okJam && jamTutupInput) jamTutupInput.focus();
                else if (!okTgl && tglMulai && !tglMulai.checkValidity()) tglMulai.focus();
                else if (!okTgl && tglSelesai) tglSelesai.focus();
            }
        });
    }

    const defaultLat = -7.797068;
    const defaultLng = 110.370529;

    const map = L.map('map-picker').setView([defaultLat, defaultLng], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    const lokasiInput = document.getElementById('lokasi');

    function updateAddressFromCoords(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    lokasiInput.value = data.display_name;
                }
            })
            .catch(() => {});
    }

    map.on('click', function (e) {
        const { lat, lng } = e.latlng;
        marker.setLatLng([lat, lng]);
        updateAddressFromCoords(lat, lng);
    });

    marker.on('dragend', function () {
        const { lat, lng } = marker.getLatLng();
        updateAddressFromCoords(lat, lng);
    });

    document.getElementById('btn-cari-lokasi').addEventListener('click', function () {
        const query = lokasiInput.value.trim();
        if (!query) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    const first = data[0];
                    const lat = parseFloat(first.lat);
                    const lon = parseFloat(first.lon);
                    map.setView([lat, lon], 14);
                    marker.setLatLng([lat, lon]);
                }
            });
    });
});
</script>
