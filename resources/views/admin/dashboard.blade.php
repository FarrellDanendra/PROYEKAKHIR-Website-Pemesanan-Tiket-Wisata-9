<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Dashboard Administrator</span>
    </x-slot>

    @php
        $totalWisata = \App\Models\Wisata::count();
        $pengelolaMenungguVerifikasi = \App\Models\PengajuanPengelola::where('status', \App\Models\PengajuanPengelola::STATUS_MENUNGGU)->count();
        $tiketTerbayar = \App\Models\Pemesanan::whereIn('status', ['paid', 'sudah_digunakan'])->count();
        $refundMenunggu = \App\Models\Pemesanan::where('status', 'refund')->count();
        $totalPengguna = \App\Models\User::count();
        $recentUsers = \App\Models\User::latest()->take(6)->get();
    @endphp

    <div class="space-y-6">
        <!-- General Report Section -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-800 font-brand">General Report</h2>
                <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">
                    Laporan Rekap &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="rubick-card rubick-card-hover p-5" data-aos="fade-up" data-aos-delay="0">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center">
                            <i class="fas fa-map-marked-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-[#1C3FAA]">
                            Aktif
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $totalWisata }}</div>
                        <div class="text-xs text-slate-500 mt-1">Total Destinasi Wisata</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fas fa-ticket-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                            Paid
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $tiketTerbayar }}</div>
                        <div class="text-xs text-slate-500 mt-1">Tiket Terbayar</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fas fa-undo-alt text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                            Menunggu
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $refundMenunggu }}</div>
                        <div class="text-xs text-slate-500 mt-1">Pengajuan Refund</div>
                    </div>
                </div>

                <div class="rubick-card rubick-card-hover p-5" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fas fa-users text-lg"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-700">
                            Akun
                        </span>
                    </div>
                    <div class="mt-5">
                        <div class="text-2xl font-extrabold text-slate-800 font-brand">{{ $totalPengguna }}</div>
                        <div class="text-xs text-slate-500 mt-1">Total Pengguna</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Antrean Verifikasi Pengelola -->
        <div>
            <a href="{{ route('admin.verifikasi-pengelola.index') }}"
               class="rubick-card rubick-card-hover p-5 flex items-center justify-between gap-4 border-l-4 border-l-[#1C3FAA]">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1C3FAA] flex items-center justify-center shrink-0">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800 font-brand">Verifikasi Pengelola</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $pengelolaMenungguVerifikasi }} pengajuan wisatawan menunggu verifikasi
                        </div>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $pengelolaMenungguVerifikasi > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }} shrink-0">
                    {{ $pengelolaMenungguVerifikasi }} Menunggu &rarr;
                </span>
            </a>
        </div>

        <!-- Pengguna Terbaru -->
        <div data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-bold text-slate-800 font-brand">Pengguna Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-[#1C3FAA] hover:underline">Kelola Pengguna &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($recentUsers as $u)
                    <div class="rubick-card px-4 py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-[#1C3FAA] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-800 truncate">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-400 truncate">{{ $u->email }}</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600 shrink-0">
                            {{ $u->getRoleNames()->first() ?? $u->role }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
