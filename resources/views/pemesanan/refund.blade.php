<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-travela-navy font-brand">Pengajuan Refund</span>
                    <h2 class="font-brand font-extrabold text-2xl text-gray-900">
                        Refund Tiket: {{ $pemesanan->kode_tiket }}
                    </h2>
                </div>
                <a href="{{ route('wisatawan.dashboard') }}" class="text-xs font-bold text-travela-navy hover:underline">&larr; Kembali ke Dashboard</a>
            </div>

            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 p-6 sm:p-8 space-y-6">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-sm space-y-1">
                    <p><strong>Destinasi:</strong> {{ $pemesanan->wisata->nama }}</p>
                    <p><strong>Tanggal Kunjungan:</strong> {{ $pemesanan->tanggal_kunjungan->format('d M Y') }}</p>
                    <p><strong>Total Pembayaran:</strong> Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
                </div>

                <form action="{{ route('pemesanan.refund.store', $pemesanan) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="alasan_refund" class="block text-sm font-semibold text-gray-700">
                            Alasan Pengajuan Refund <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alasan_refund" id="alasan_refund" rows="4" required
                                  placeholder="Jelaskan alasan Anda mengajukan refund..."
                                  class="mt-1.5 block w-full rounded-xl border-gray-300 shadow-sm focus:border-travela-navy focus:ring-travela-navy sm:text-sm">{{ old('alasan_refund') }}</textarea>
                        @error('alasan_refund') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-3 pt-2">
                        <a href="{{ route('wisatawan.dashboard') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 rounded-full text-xs font-bold text-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-sm transition">
                            Kirim Pengajuan Refund
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
