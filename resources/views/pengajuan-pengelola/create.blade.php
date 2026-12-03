<x-app-layout>
    <div class="bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs uppercase font-bold tracking-widest text-[#13357B] font-brand">Kemitraan Destinasi</span>
                    <h1 class="font-brand font-extrabold text-2xl sm:text-3xl text-gray-900 leading-tight">
                        Ajukan Jadi Pengelola Wisata
                    </h1>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Daftarkan diri atau badan usaha Anda untuk mengelola destinasi wisata dan penjualan tiket di mlaku.io.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('profile.edit') }}"
                       class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Profil Saya
                    </a>
                    <a href="{{ route('wisatawan.dashboard') }}"
                       class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        &larr; Dashboard
                    </a>
                </div>
            </div>

            <!-- Kartu Status Pengajuan (Tampil jika pernah mengajukan) -->
            @if ($pengajuanTerakhir)
                @php
                    $statusConfig = match ($pengajuanTerakhir->status) {
                        \App\Models\PengajuanPengelola::STATUS_MENUNGGU => [
                            'border' => 'border-amber-200',
                            'bg' => 'bg-amber-50/70',
                            'badge' => 'bg-amber-100 text-amber-800',
                            'icon' => 'fa-clock text-amber-600',
                            'label' => 'Menunggu Verifikasi',
                        ],
                        \App\Models\PengajuanPengelola::STATUS_DISETUJUI => [
                            'border' => 'border-emerald-200',
                            'bg' => 'bg-emerald-50/70',
                            'badge' => 'bg-emerald-100 text-emerald-800',
                            'icon' => 'fa-check-circle text-emerald-600',
                            'label' => 'Disetujui',
                        ],
                        default => [
                            'border' => 'border-rose-200',
                            'bg' => 'bg-rose-50/70',
                            'badge' => 'bg-rose-100 text-rose-800',
                            'icon' => 'fa-times-circle text-rose-600',
                            'label' => 'Ditolak',
                        ],
                    };
                @endphp

                <div class="bg-white rounded-2xl border {{ $statusConfig['border'] }} shadow-sm overflow-hidden">
                    <div class="px-6 py-4 {{ $statusConfig['bg'] }} border-b {{ $statusConfig['border'] }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <i class="fas {{ $statusConfig['icon'] }} text-xl"></i>
                            <div>
                                <h2 class="font-brand font-bold text-base text-slate-900">Status Pengajuan Anda</h2>
                                <p class="text-xs text-slate-500">
                                    Diajukan pada {{ $pengajuanTerakhir->created_at->format('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                        <span class="px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusConfig['badge'] }} self-start sm:self-auto">
                            {{ $statusConfig['label'] }}
                        </span>
                    </div>

                    <div class="p-6 space-y-5">
                        @if ($pengajuanTerakhir->isMenunggu())
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-800">
                                <strong>Pengajuan sedang diperiksa admin.</strong> Anda tidak dapat mengirim pengajuan baru selama pengajuan ini masih berstatus Menunggu Verifikasi.
                            </div>
                        @endif

                        @if ($pengajuanTerakhir->isDitolak())
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 space-y-1">
                                <div class="text-xs font-bold uppercase tracking-wider text-rose-700">
                                    Catatan Alasan Penolakan dari Admin:
                                </div>
                                <p class="text-sm text-rose-900 font-medium leading-relaxed">
                                    {{ $pengajuanTerakhir->catatan_admin ?: 'Tidak ada catatan tambahan.' }}
                                </p>
                                <p class="text-xs text-rose-600 pt-1">
                                    Silakan perbaiki data/dokumen Anda dan kirim ulang pengajuan melalui formulir di bawah ini.
                                </p>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                                <span class="font-semibold text-slate-800">{{ $pengajuanTerakhir->nama_lengkap }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Pengelola / Badan Usaha</span>
                                <span class="font-semibold text-slate-800">{{ $pengajuanTerakhir->nama_usaha }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Email Kontak Aktif</span>
                                <span class="font-semibold text-slate-800">{{ $pengajuanTerakhir->email_kontak }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">No. Telepon / WhatsApp</span>
                                <span class="font-semibold text-slate-800">{{ $pengajuanTerakhir->no_telepon }}</span>
                            </div>
                            <div class="sm:col-span-2 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Lengkap</span>
                                <span class="font-medium text-slate-700">{{ $pengajuanTerakhir->alamat }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="{{ route('pengajuan-pengelola.dokumen', [$pengajuanTerakhir, 'ktp']) }}"
                               target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#13357B] text-xs font-bold transition">
                                <i class="fas fa-id-card"></i>
                                <span>Lihat Dokumen KTP</span>
                            </a>
                            <a href="{{ route('pengajuan-pengelola.dokumen', [$pengajuanTerakhir, 'izin']) }}"
                               target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#13357B] text-xs font-bold transition">
                                <i class="fas fa-file-alt"></i>
                                <span>Lihat Surat Izin</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Formulir Pengajuan (Hanya tampil jika belum mengajukan atau ditolak) -->
            @if ($bolehMengajukan)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    <div class="mb-6 pb-4 border-b border-slate-100">
                        <h2 class="font-brand font-bold text-lg text-slate-900">
                            {{ $pengajuanTerakhir && $pengajuanTerakhir->isDitolak() ? 'Formulir Pengajuan Ulang Pengelola Wisata' : 'Formulir Pengajuan Pengelola Wisata' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Lengkapi data diri, kontak aktif, nama pengelola/badan usaha, dan unggah dokumen KTP serta surat izin (JPG, PNG, atau PDF maksimal 2 MB).
                        </p>
                    </div>

                    <form action="{{ route('pengajuan-pengelola.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="nama_lengkap" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                    Nama Lengkap Pemohon <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" required
                                       value="{{ old('nama_lengkap', $pengajuanTerakhir->nama_lengkap ?? Auth::user()->name) }}"
                                       placeholder="Contoh: Budi Santoso"
                                       class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#13357B] focus:ring-[#13357B]">
                                @error('nama_lengkap')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nama_usaha" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                    Nama Pengelola / Badan Usaha <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="nama_usaha" id="nama_usaha" required
                                       value="{{ old('nama_usaha', $pengajuanTerakhir->nama_usaha ?? '') }}"
                                       placeholder="Contoh: Pokdarwis Pantai Indah / PT Pesona Alam"
                                       class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#13357B] focus:ring-[#13357B]">
                                @error('nama_usaha')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email_kontak" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                    Email Kontak Aktif <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email_kontak" id="email_kontak" required
                                       value="{{ old('email_kontak', $pengajuanTerakhir->email_kontak ?? Auth::user()->email) }}"
                                       placeholder="email@domain.com"
                                       class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#13357B] focus:ring-[#13357B]">
                                @error('email_kontak')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="no_telepon" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                    No. Telepon / WhatsApp Aktif <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="no_telepon" id="no_telepon" required
                                       value="{{ old('no_telepon', $pengajuanTerakhir->no_telepon ?? Auth::user()->no_telepon) }}"
                                       placeholder="081234567890"
                                       class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#13357B] focus:ring-[#13357B]">
                                @error('no_telepon')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Alamat Lengkap Pengelola / Usaha <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" rows="3" required
                                      placeholder="Tuliskan alamat lengkap tempat tinggal atau kantor pengelola..."
                                      class="mt-1.5 block w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#13357B] focus:ring-[#13357B]">{{ old('alamat', $pengajuanTerakhir->alamat ?? Auth::user()->alamat) }}</textarea>
                            @error('alamat')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <label for="dokumen_ktp" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Upload Dokumen Identitas (KTP) <span class="text-rose-500">*</span>
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5 mb-2">Format: JPG, PNG, atau PDF (Maks. 2 MB)</p>
                                <input type="file" name="dokumen_ktp" id="dokumen_ktp" required accept=".jpg,.jpeg,.png,.pdf"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#13357B] file:text-white hover:file:bg-blue-900">
                                @error('dokumen_ktp')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <label for="dokumen_izin" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Upload Surat Izin Usaha / Pengelolaan <span class="text-rose-500">*</span>
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5 mb-2">Format: JPG, PNG, atau PDF (Maks. 2 MB)</p>
                                <input type="file" name="dokumen_izin" id="dokumen_izin" required accept=".jpg,.jpeg,.png,.pdf"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#13357B] file:text-white hover:file:bg-blue-900">
                                @error('dokumen_izin')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex justify-end">
                            <button type="submit"
                                    class="px-6 py-3 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-md transition font-brand">
                                <i class="fas fa-paper-plane mr-1.5"></i>
                                {{ $pengajuanTerakhir && $pengajuanTerakhir->isDitolak() ? 'Kirim Pengajuan Ulang' : 'Kirim Pengajuan Pengelola' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
