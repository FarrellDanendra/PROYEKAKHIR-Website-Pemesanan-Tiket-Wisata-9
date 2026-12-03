<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Verifikasi Pengelola Wisata</span>
    </x-slot>

    <div class="space-y-6" x-data="{ rejectModalOpen: false, rejectAction: '', rejectName: '' }">
        <!-- Header & Ringkasan Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-800 font-brand">Verifikasi Pengajuan Pengelola Wisata</h2>
                <p class="text-xs text-slate-500">Periksa dokumen identitas dan surat izin wisatawan yang mengajukan diri menjadi Pengelola Wisata.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <a href="{{ route('admin.verifikasi-pengelola.index', ['status' => 'semua']) }}"
                   class="px-3.5 py-2 rounded-xl border transition {{ $statusFilter === 'semua' ? 'bg-[#1C3FAA] text-white border-[#1C3FAA]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    Semua
                </a>
                <a href="{{ route('admin.verifikasi-pengelola.index', ['status' => 'menunggu']) }}"
                   class="px-3.5 py-2 rounded-xl border transition {{ $statusFilter === 'menunggu' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    Menunggu ({{ $counts['menunggu'] }})
                </a>
                <a href="{{ route('admin.verifikasi-pengelola.index', ['status' => 'disetujui']) }}"
                   class="px-3.5 py-2 rounded-xl border transition {{ $statusFilter === 'disetujui' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    Disetujui ({{ $counts['disetujui'] }})
                </a>
                <a href="{{ route('admin.verifikasi-pengelola.index', ['status' => 'ditolak']) }}"
                   class="px-3.5 py-2 rounded-xl border transition {{ $statusFilter === 'ditolak' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    Ditolak ({{ $counts['ditolak'] }})
                </a>
            </div>
        </div>

        <!-- Pencarian -->
        <div class="rubick-card p-5">
            <form action="{{ route('admin.verifikasi-pengelola.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="text" name="cari" value="{{ request('cari') }}"
                       placeholder="Cari nama pemohon, nama badan usaha, atau email..."
                       class="flex-1 text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Cari
                    </button>
                    @if (request()->filled('cari'))
                        <a href="{{ route('admin.verifikasi-pengelola.index', ['status' => $statusFilter]) }}"
                           class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @error('catatan_admin')
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
                {{ $message }}
            </div>
        @enderror

        <!-- Daftar Pengajuan -->
        <div class="rubick-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pemohon &amp; Usaha</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kontak &amp; Alamat</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Dokumen</th>
                            <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pengajuans as $p)
                            <tr class="hover:bg-slate-50/70 transition align-top">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-slate-800">{{ $p->nama_lengkap }}</div>
                                    <div class="text-xs font-semibold text-[#1C3FAA] mt-0.5">{{ $p->nama_usaha }}</div>
                                    <div class="text-[11px] text-slate-400 mt-1">
                                        Akun: {{ $p->user->email ?? '-' }} &bull; {{ $p->created_at->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600 max-w-xs space-y-1">
                                    <div><i class="fas fa-envelope text-slate-400 mr-1.5"></i>{{ $p->email_kontak }}</div>
                                    <div><i class="fas fa-phone text-slate-400 mr-1.5"></i>{{ $p->no_telepon }}</div>
                                    <div class="text-slate-500 leading-relaxed">{{ $p->alamat }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap space-y-1.5">
                                    <div>
                                        <a href="{{ route('pengajuan-pengelola.dokumen', [$p, 'ktp']) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#1C3FAA] font-bold transition">
                                            <i class="fas fa-id-card"></i> Lihat KTP
                                        </a>
                                    </div>
                                    <div>
                                        <a href="{{ route('pengajuan-pengelola.dokumen', [$p, 'izin']) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition">
                                            <i class="fas fa-file-alt"></i> Lihat Surat Izin
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($p->isMenunggu())
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-amber-100 text-amber-800 whitespace-nowrap">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif ($p->isDisetujui())
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-700 whitespace-nowrap">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-rose-100 text-rose-700 whitespace-nowrap">
                                            Ditolak
                                        </span>
                                        @if ($p->catatan_admin)
                                            <p class="mt-2 text-[11px] text-rose-600 text-left bg-rose-50 border border-rose-100 rounded-lg p-2 max-w-[220px]">
                                                <strong>Alasan:</strong> {{ $p->catatan_admin }}
                                            </p>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    @if ($p->isMenunggu())
                                        <form action="{{ route('admin.verifikasi-pengelola.approve', $p) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Setujui pengajuan {{ $p->nama_lengkap }}? Role akun akan otomatis diubah menjadi Pengelola Wisata.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <button type="button"
                                                @click="rejectModalOpen = true; rejectAction = '{{ route('admin.verifikasi-pengelola.reject', $p) }}'; rejectName = '{{ addslashes($p->nama_lengkap . ' (' . $p->nama_usaha . ')') }}'"
                                                class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition">
                                            Tolak
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            Oleh {{ $p->verifikator->name ?? 'Admin' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                                    Belum ada data pengajuan pengelola wisata.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pengajuans->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tolak Pengajuan -->
        <div x-show="rejectModalOpen" x-transition style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
            <div @click.outside="rejectModalOpen = false" class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-brand font-bold text-lg text-slate-900">Tolak Pengajuan Pengelola</h3>
                    <button type="button" @click="rejectModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <p class="text-xs text-slate-600">
                    Pemohon: <strong x-text="rejectName"></strong>
                </p>
                <form :action="rejectAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="catatan_admin" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Catatan Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="catatan_admin" id="catatan_admin" rows="4" required minlength="5"
                                  placeholder="Jelaskan dokumen atau data apa yang kurang/tidak valid..."
                                  class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-rose-500 focus:ring-rose-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="rejectModalOpen = false"
                                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                            Kirim Penolakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
