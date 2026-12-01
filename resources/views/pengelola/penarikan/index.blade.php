<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Penarikan Saldo Pendapatan Pengelola</span>
    </x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Saldo -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Pemasukan</p>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-emerald-600 font-brand mt-3">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Akumulasi transaksi paid &amp; sudah digunakan</p>
            </div>

            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-rose-500">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Pengeluaran (Penarikan)</p>
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-rose-600 font-brand mt-3">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Total dana yang sudah ditarik</p>
            </div>

            <div class="rubick-card rubick-card-hover p-6 border-l-4 border-[#1C3FAA]">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Saldo Tersedia</p>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-800 font-brand mt-3">
                    Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Maksimal nominal yang dapat ditarik</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Penarikan Dana -->
            <div class="lg:col-span-5 rubick-card p-6">
                <h3 class="text-lg font-bold text-slate-800 font-brand mb-1">Ajukan Penarikan Dana</h3>
                <p class="text-xs text-slate-500 mb-5">
                    Dana akan otomatis mengurangi saldo tersedia dan tercatat sebagai riwayat pengeluaran.
                </p>

                <form id="form-penarikan-dana" action="{{ route('pengelola.penarikan.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

                    <div>
                        <label for="nominal" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Nominal Penarikan (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="nominal" id="nominal" required
                               min="1" max="{{ (int) $saldoTersedia }}" step="1"
                               value="{{ old('nominal') }}"
                               placeholder="Maks. {{ number_format($saldoTersedia, 0, ',', '.') }}"
                               {{ $saldoTersedia <= 0 ? 'disabled' : '' }}
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <p class="mt-1 text-[11px] text-slate-500">
                            Saldo tersedia saat ini: <strong>Rp {{ number_format($saldoTersedia, 0, ',', '.') }}</strong>
                        </p>
                        @error('nominal') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="metode_tujuan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Bank / E-Wallet Tujuan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="metode_tujuan" id="metode_tujuan" required
                               value="{{ old('metode_tujuan', 'Transfer Bank BCA') }}"
                               placeholder="Contoh: Transfer Bank BCA / Mandiri / DANA"
                               {{ $saldoTersedia <= 0 ? 'disabled' : '' }}
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        @error('metode_tujuan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nomor_rekening" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Nomor Rekening / Akun Tujuan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nomor_rekening" id="nomor_rekening" required
                               value="{{ old('nomor_rekening') }}"
                               placeholder="Contoh: 1234567890 a/n Pengelola"
                               {{ $saldoTersedia <= 0 ? 'disabled' : '' }}
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        @error('nomor_rekening') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="keterangan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Keterangan (Opsional)
                        </label>
                        <input type="text" name="keterangan" id="keterangan" maxlength="255"
                               value="{{ old('keterangan') }}"
                               placeholder="Contoh: Penarikan pendapatan tiket bulan ini"
                               {{ $saldoTersedia <= 0 ? 'disabled' : '' }}
                               class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        @error('keterangan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" id="btn-submit-penarikan"
                            {{ $saldoTersedia <= 0 ? 'disabled' : '' }}
                            class="w-full py-3 bg-[#1C3FAA] hover:bg-blue-800 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                        {{ $saldoTersedia > 0 ? 'Tarik Dana Sekarang' : 'Saldo Belum Tersedia' }}
                    </button>
                </form>
            </div>

            <!-- Riwayat Pengeluaran / Penarikan Pengelola -->
            <div class="lg:col-span-7 rubick-card overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 font-brand">Riwayat Penarikan (Pengeluaran)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar penarikan dana yang telah diproses dari saldo Anda.</p>
                    </div>
                    <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">
                        Lihat Laporan Rekap &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kode &amp; Tanggal</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Keterangan</th>
                                <th class="px-5 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Nominal</th>
                                <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($riwayatPenarikan as $item)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-4 text-xs">
                                        <span class="font-mono font-bold text-[#1C3FAA] block">{{ $item->kode_penarikan }}</span>
                                        <span class="text-slate-500">{{ $item->tanggal_penarikan->format('d M Y H:i') }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-700">
                                        <p class="font-semibold text-slate-800">{{ $item->keterangan ?? 'Penarikan saldo pendapatan' }}</p>
                                        <p class="text-slate-500 mt-0.5">{{ $item->metode_tujuan }} &bull; {{ $item->nomor_rekening }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-right font-extrabold text-rose-600 whitespace-nowrap">
                                        - Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400">
                                        Belum ada riwayat penarikan dana.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($riwayatPenarikan->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $riwayatPenarikan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('form-penarikan-dana');
        const btn = document.getElementById('btn-submit-penarikan');
        const nominalInput = document.getElementById('nominal');
        const maxSaldo = {{ (int) $saldoTersedia }};

        if (nominalInput) {
            nominalInput.addEventListener('input', function () {
                const val = parseInt(this.value || '0', 10);
                if (val > maxSaldo) {
                    this.setCustomValidity('Nominal penarikan tidak boleh melebihi saldo tersedia (Rp ' + maxSaldo.toLocaleString('id-ID') + ').');
                } else if (val < 1 && this.value !== '') {
                    this.setCustomValidity('Nominal penarikan minimal Rp 1.');
                } else {
                    this.setCustomValidity('');
                }
            });
        }

        if (form && btn) {
            form.addEventListener('submit', function (e) {
                if (!form.checkValidity()) {
                    return;
                }
                if (btn.dataset.submitted === '1') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitted = '1';
                btn.disabled = true;
                btn.textContent = 'Memproses Penarikan...';
            });
        }
    });
    </script>
</x-app-layout>
