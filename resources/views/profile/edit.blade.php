<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Pengaturan Profil Akun</span>
    </x-slot>

    @php
        $authUser = auth()->user();
        $roleName = $authUser->getRoleNames()->first() ?? $authUser->role ?? 'wisatawan';
    @endphp

    <div class="{{ $authUser->hasAnyRole(['admin', 'pengelola', 'petugas']) ? '' : 'bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 min-h-[calc(100vh-200px)]' }}">
        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Header Kartu Profil -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#13357B] text-white font-brand font-extrabold text-xl flex items-center justify-center shadow-md shrink-0">
                        {{ strtoupper(substr($authUser->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="font-brand text-xl sm:text-2xl font-extrabold text-slate-900">
                                {{ $authUser->name }}
                            </h1>
                            <span class="px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-blue-100 text-[#13357B]">
                                {{ ucfirst($roleName) }}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $authUser->email }}</p>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition self-start sm:self-auto">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            @if ($authUser->hasRole('wisatawan'))
                @php
                    $pengajuanProfil = $authUser->latestPengajuanPengelola;
                @endphp
                <div class="bg-white rounded-2xl border border-blue-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-brand text-base sm:text-lg font-bold text-slate-900">
                                Ajukan Jadi Pengelola Wisata
                            </h2>
                            @if ($pengajuanProfil)
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $pengajuanProfil->isMenunggu() ? 'bg-amber-100 text-amber-800' : ($pengajuanProfil->isDisetujui() ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $pengajuanProfil->statusLabel() }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">
                            Ingin mendaftarkan dan mengelola destinasi wisata Anda sendiri? Lengkapi formulir pengajuan dan dokumen identitas untuk verifikasi admin.
                        </p>
                        @if ($pengajuanProfil && $pengajuanProfil->isDitolak() && $pengajuanProfil->catatan_admin)
                            <p class="text-xs text-rose-600 font-semibold pt-1">
                                Catatan Admin: {{ $pengajuanProfil->catatan_admin }}
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('pengajuan-pengelola.create') }}"
                       class="px-5 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition shrink-0 text-center">
                        {{ $pengajuanProfil && $pengajuanProfil->isMenunggu() ? 'Lihat Status Pengajuan' : 'Ajukan Jadi Pengelola Wisata' }}
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="bg-white rounded-2xl border border-rose-200 shadow-sm p-6 sm:p-8">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
