<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Check In Tiket Pengunjung</span>
    </x-slot>

    <div class="max-w-xl mx-auto space-y-6">
        <div class="flex justify-end">
            <a href="{{ route('petugas.dashboard') }}" class="text-xs font-bold text-[#1C3FAA] hover:underline">
                Lihat Riwayat Tiket &rarr;
            </a>
        </div>

        <div class="rubick-card p-6 md:p-8 space-y-6">
            <div>
                <h3 class="text-xl font-bold text-slate-800 font-brand">Konfirmasi Tiket Pengunjung</h3>
                <p class="text-sm text-slate-500 mt-1">
                    Scan QR Code pada e-tiket pengunjung atau masukkan kode pemesanan tiket berstatus <strong>Paid</strong> secara manual.
                </p>
            </div>

            <!-- Tombol & Area Scan QR Kamera -->
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <button type="button" id="btn-start-scan"
                            class="flex-1 py-2.5 px-4 bg-blue-50 hover:bg-blue-100 text-[#1C3FAA] border border-[#1C3FAA]/30 text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 uppercase tracking-wider font-brand">
                        <i class="fas fa-camera"></i> Scan QR / Barcode Kamera
                    </button>
                    <button type="button" id="btn-stop-scan"
                            class="hidden py-2.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold rounded-xl transition uppercase tracking-wider font-brand">
                        Tutup Kamera
                    </button>
                </div>

                <div id="qr-reader-wrapper" class="hidden rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 p-2">
                    <div id="qr-reader" class="w-full"></div>
                </div>
                <p id="qr-scan-error" class="hidden text-xs font-semibold text-rose-600"></p>
            </div>

            <form id="checkin-form" action="{{ route('petugas.checkin.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="kode_tiket" class="block text-sm font-semibold text-slate-700">
                        Kode Pemesanan Tiket <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_tiket" id="kode_tiket" required autofocus
                           value="{{ old('kode_tiket') }}"
                           placeholder="Contoh: TKT-AB12CD34"
                           class="mt-1.5 block w-full font-mono uppercase rounded-xl border-slate-300 bg-white text-slate-800 shadow-sm focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                    @error('kode_tiket')
                        <p class="mt-2 text-sm font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full px-5 py-3 bg-[#1C3FAA] hover:bg-blue-800 text-white text-sm font-bold rounded-xl shadow-sm transition uppercase tracking-wider font-brand">
                    Konfirmasi Check-In
                </button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const startBtn = document.getElementById('btn-start-scan');
        const stopBtn = document.getElementById('btn-stop-scan');
        const wrapper = document.getElementById('qr-reader-wrapper');
        const errorEl = document.getElementById('qr-scan-error');
        const kodeInput = document.getElementById('kode_tiket');
        const form = document.getElementById('checkin-form');
        let html5QrCode = null;

        async function stopScanner() {
            if (html5QrCode) {
                try {
                    await html5QrCode.stop();
                    await html5QrCode.clear();
                } catch (e) {}
                html5QrCode = null;
            }
            wrapper.classList.add('hidden');
            stopBtn.classList.add('hidden');
            startBtn.classList.remove('hidden');
        }

        startBtn.addEventListener('click', async function () {
            errorEl.classList.add('hidden');
            if (typeof Html5Qrcode === 'undefined') {
                errorEl.textContent = 'Library scanner QR gagal dimuat. Periksa koneksi internet Anda.';
                errorEl.classList.remove('hidden');
                return;
            }

            wrapper.classList.remove('hidden');
            stopBtn.classList.remove('hidden');
            startBtn.classList.add('hidden');

            html5QrCode = new Html5Qrcode('qr-reader');
            try {
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    async (decodedText) => {
                        kodeInput.value = decodedText.trim().toUpperCase();
                        await stopScanner();
                        form.submit();
                    },
                    () => {}
                );
            } catch (err) {
                errorEl.textContent = 'Kamera tidak dapat diakses atau tidak ditemukan. Gunakan input manual di bawah.';
                errorEl.classList.remove('hidden');
                await stopScanner();
            }
        });

        stopBtn.addEventListener('click', stopScanner);
    });
    </script>
</x-app-layout>
