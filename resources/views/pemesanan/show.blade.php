<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Detail E-Tiket: {{ $pemesanan->kode_tiket }}</span>
    </x-slot>

    <div class="{{ auth()->user()->hasRole('pengelola') ? '' : 'bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]' }}">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-[#13357B] font-brand">E-Ticket</span>
                    <h2 class="font-brand font-extrabold text-2xl sm:text-3xl text-gray-900">
                        Detail E-Tiket: {{ $pemesanan->kode_tiket }}
                    </h2>
                </div>
                <a href="{{ auth()->user()->hasRole('wisatawan') ? route('wisatawan.dashboard') : route('pemesanan.index') }}"
                   class="text-xs font-bold text-[#13357B] hover:underline">
                    &larr; Kembali ke Daftar Pemesanan
                </a>
            </div>

            <!-- Pemberitahuan Refund Berhasil -->
            @if ($pemesanan->status === 'refund_berhasil')
                <div class="p-5 bg-blue-50 border-l-4 border-[#13357B] rounded-xl shadow-sm">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-[#13357B] text-xl mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-bold text-[#13357B] uppercase tracking-wide">Pemberitahuan Pengembalian Dana (Refund Berhasil)</h4>
                            <p class="text-sm text-gray-700 mt-1 leading-relaxed">
                                {{ $pemesanan->alasan_refund ?? 'Tiket ini telah dikembalikan (refund) oleh sistem.' }}
                            </p>
                            @if ($pemesanan->refund_processed_at)
                                <p class="text-xs text-gray-500 mt-2">
                                    Diproses pada: {{ $pemesanan->refund_processed_at->format('d M Y H:i') }} WIB
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if ($pemesanan->status === 'proses')
                <div class="p-4 bg-sky-50 border-l-4 border-sky-600 rounded-xl shadow-sm">
                    <p class="text-sm font-bold text-sky-900">Menunggu Verifikasi Pembayaran</p>
                    <p class="text-xs text-sky-800 mt-0.5">
                        Bukti pembayaran telah diunggah dan sedang menunggu persetujuan dari pengelola destinasi.
                    </p>
                </div>
            @endif

            @if ($pemesanan->status === 'pending' && $pemesanan->batas_bayar)
                <div class="p-4 bg-blue-50 border-l-4 border-[#13357B] rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                    <div>
                        <p class="text-sm font-bold text-[#13357B]">Menunggu Pembayaran</p>
                        <p class="text-xs text-gray-600">
                            Batas waktu: {{ $pemesanan->batas_bayar->format('d M Y H:i:s') }}
                            (<span id="detail-countdown" class="font-mono font-bold text-rose-600">...</span>)
                        </p>
                    </div>
                    @if ($pemesanan->user_id === auth()->id() && $pemesanan->isPendingActive())
                        <a href="{{ route('pemesanan.pay', $pemesanan) }}" class="px-5 py-2 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition">
                            Bayar Sekarang
                        </a>
                    @endif
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6 sm:p-8 space-y-6">
                <div class="flex justify-between items-center border-b border-gray-100 pb-5">
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-bold tracking-wider">Kode Pemesanan</p>
                        <h3 class="text-2xl font-mono font-extrabold text-[#13357B] mt-0.5">{{ $pemesanan->kode_tiket }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] text-gray-400 uppercase font-bold tracking-wider mb-1">Status</p>
                        @php
                            $badgeMap = [
                                'pending' => ['bg-amber-100 text-amber-800', 'Pending'],
                                'proses' => ['bg-sky-100 text-sky-800', 'Proses'],
                                'paid' => ['bg-emerald-100 text-emerald-800', 'Paid'],
                                'refund' => ['bg-purple-100 text-purple-800', 'Pengajuan Refund'],
                                'refund_berhasil' => ['bg-blue-100 text-blue-800', 'Refund Berhasil'],
                                'sudah_digunakan' => ['bg-teal-100 text-teal-800', 'Sudah Digunakan'],
                                'kadaluarsa' => ['bg-rose-100 text-rose-800', 'Kadaluarsa'],
                            ];
                            [$badgeClass, $badgeLabel] = $badgeMap[$pemesanan->status] ?? ['bg-gray-100 text-gray-800', ucfirst($pemesanan->status)];
                        @endphp
                        <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Destinasi Wisata</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->wisata->nama ?? 'Wisata Dihapus' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Tanggal Kunjungan</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->tanggal_kunjungan->format('d F Y') }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Nama Pemesan</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->nama_pemesan ?? $pemesanan->user->name ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Email</p>
                        <p class="font-bold text-gray-900 mt-1 break-all">{{ $pemesanan->email_pemesan ?? $pemesanan->user->email ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Nomor Telepon</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->no_telepon ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Metode Pembayaran</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->metode_pembayaran ?? '-' }}</p>
                    </div>
                    <div class="sm:col-span-2 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                        <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Alamat</p>
                        <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->alamat ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-100">
                        <p class="text-[11px] uppercase font-bold text-emerald-600 tracking-wider">Jumlah &amp; Total Biaya</p>
                        <p class="font-extrabold text-emerald-700 text-base mt-1">{{ $pemesanan->jumlah_tiket }} Tiket (Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }})</p>
                        @if ($pemesanan->diskon > 0)
                            <p class="text-[11px] text-[#13357B] font-semibold mt-0.5">Promo {{ $pemesanan->kode_promo }} (-Rp {{ number_format($pemesanan->diskon, 0, ',', '.') }})</p>
                        @endif
                    </div>
                    @if ($pemesanan->paid_at)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Waktu Pembayaran Disetujui</p>
                            <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->paid_at->format('d M Y H:i') }}</p>
                        </div>
                    @endif
                    @if ($pemesanan->used_at)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <p class="text-[11px] uppercase font-bold text-gray-400 tracking-wider">Waktu Digunakan (Check-in)</p>
                            <p class="font-bold text-gray-900 mt-1">{{ $pemesanan->used_at->format('d M Y H:i') }} ({{ $pemesanan->petugas->name ?? 'Petugas' }})</p>
                        </div>
                    @endif
                </div>

                @if ($pemesanan->bukti_pembayaran)
                    @php
                        $buktiSrc = \Illuminate\Support\Str::startsWith($pemesanan->bukti_pembayaran, ['data:', 'http://', 'https://'])
                            ? $pemesanan->bukti_pembayaran
                            : asset('storage/' . $pemesanan->bukti_pembayaran);
                    @endphp
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#13357B] font-brand">
                            Foto Bukti Pembayaran
                        </p>
                        <a href="{{ $buktiSrc }}" target="_blank" class="inline-block">
                            <img src="{{ $buktiSrc }}"
                                 alt="Bukti Pembayaran {{ $pemesanan->kode_tiket }}"
                                 class="max-h-72 w-auto rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm object-contain">
                        </a>
                    </div>
                @endif

                @if ($pemesanan->bukti_refund)
                    @php
                        $buktiRefundSrc = \Illuminate\Support\Str::startsWith($pemesanan->bukti_refund, ['data:', 'http://', 'https://'])
                            ? $pemesanan->bukti_refund
                            : asset('storage/' . $pemesanan->bukti_refund);
                    @endphp
                    <div class="p-5 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#13357B] font-brand">
                            Foto Bukti Pembayaran Refund
                        </p>
                        <a href="{{ $buktiRefundSrc }}" target="_blank" class="inline-block">
                            <img src="{{ $buktiRefundSrc }}"
                                 alt="Bukti Pembayaran Refund {{ $pemesanan->kode_tiket }}"
                                 class="max-h-72 w-auto rounded-xl border border-blue-200 bg-white p-1.5 shadow-sm object-contain">
                        </a>
                    </div>
                @endif

                @if ($pemesanan->alasan_refund && $pemesanan->status !== 'refund_berhasil')
                    <div class="p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <p class="text-xs text-purple-700 font-bold uppercase">Alasan Pengajuan Refund</p>
                        <p class="text-sm text-gray-800 mt-1">{{ $pemesanan->alasan_refund }}</p>
                    </div>
                @endif

                @if ($pemesanan->status === 'paid' && auth()->user()->hasRole('wisatawan') && $pemesanan->user_id === auth()->id())
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col items-center text-center space-y-3">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#13357B] font-brand">
                            QR Code E-Tiket (Tunjukkan ke Petugas)
                        </p>
                        <div id="ticket-qrcode" class="p-3 bg-white rounded-2xl border border-slate-200 shadow-sm"></div>
                        <p class="text-xs font-mono font-bold text-gray-700">{{ $pemesanan->kode_tiket }}</p>
                    </div>
                @endif

                <div class="flex flex-wrap gap-3 pt-3 border-t border-gray-100">
                    @if (in_array($pemesanan->status, ['paid', 'sudah_digunakan'], true))
                        <a href="{{ route('pemesanan.invoice', $pemesanan) }}" class="px-5 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold rounded-full shadow transition">
                            Cetak Invoice PDF
                        </a>
                    @endif

                    @if ($pemesanan->isRefundable() && $pemesanan->user_id === auth()->id() && auth()->user()->hasRole('wisatawan'))
                        <a href="{{ route('pemesanan.refund.form', $pemesanan) }}" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-full shadow transition">
                            Ajukan Refund
                        </a>
                    @endif
                </div>

                <!-- Panel Keputusan Pembayaran (Khusus Pengelola saat status proses) -->
                @role('pengelola')
                    @if ($pemesanan->status === 'proses')
                        <div class="border-t border-gray-100 pt-5">
                            <h4 class="text-sm font-bold text-gray-900 mb-3">Verifikasi Bukti Pembayaran</h4>
                            <div class="flex items-center gap-3">
                                <form action="{{ route('pemesanan.payment.decision', $pemesanan) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="decision" value="setujui">
                                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full shadow transition">
                                        Setuju
                                    </button>
                                </form>

                                <form action="{{ route('pemesanan.payment.decision', $pemesanan) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="decision" value="tolak">
                                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-full shadow transition">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Panel Keputusan Refund (Hanya Pengelola pemilik wisata) -->
                    @if ($pemesanan->status === 'refund')
                        <div class="border-t border-gray-100 pt-5 space-y-4">
                            <h4 class="text-sm font-bold text-gray-900">Tindakan Pengajuan Refund</h4>

                            <form action="{{ route('pemesanan.refund.decision', $pemesanan) }}" method="POST" enctype="multipart/form-data"
                                  class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="decision" value="setujui">

                                <div>
                                    <label for="bukti_refund" class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5">
                                        Unggah Bukti Pembayaran Refund <span class="text-rose-600">*</span>
                                    </label>
                                    <input type="file" name="bukti_refund" id="bukti_refund"
                                           accept="image/jpeg,image/png,image/jpg,image/webp,.jpeg,.png,.jpg,.webp" required
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 file:cursor-pointer">
                                    <p class="text-[11px] text-slate-500 mt-1">Format: JPG, JPEG, PNG, atau WEBP (maks. 2 MB). Wajib diunggah sebelum menyetujui refund.</p>
                                    @error('bukti_refund')
                                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full shadow transition">
                                    Setujui Refund
                                </button>
                            </form>

                            <form action="{{ route('pemesanan.refund.decision', $pemesanan) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="decision" value="tolak">
                                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-full shadow transition">
                                    Tolak Refund
                                </button>
                            </form>
                        </div>
                    @endif
                @endrole
            </div>
        </div>
    </div>

    @if ($pemesanan->status === 'paid' && auth()->user()->hasRole('wisatawan') && $pemesanan->user_id === auth()->id())
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qrContainer = document.getElementById('ticket-qrcode');
            if (qrContainer && typeof QRCode !== 'undefined') {
                new QRCode(qrContainer, {
                    text: "{{ $pemesanan->kode_tiket }}",
                    width: 170,
                    height: 170,
                    colorDark: "#13357B",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
        });
        </script>
    @endif

    @if ($pemesanan->status === 'pending' && $pemesanan->batas_bayar)
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const target = new Date("{{ $pemesanan->batas_bayar->toIso8601String() }}").getTime();
            const el = document.getElementById('detail-countdown');
            const timer = setInterval(() => {
                const diff = target - Date.now();
                if (diff <= 0) {
                    clearInterval(timer);
                    el.textContent = 'Kadaluarsa';
                    window.location.reload();
                    return;
                }
                const m = Math.floor(diff / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                el.textContent = 'Sisa ' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }, 1000);
        });
        </script>
    @endif
</x-app-layout>
