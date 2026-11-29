<x-app-layout>
    <x-slot name="header">
        <h2 class="font-brand font-bold text-xl text-slate-800 leading-tight">
            Ringkasan Administrator Sistem
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Kartu Metrik ala Metis Dashboard -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Destinasi Wisata</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900 font-brand">{{ \App\Models\Wisata::count() }}</span>
                    <span class="text-xs font-semibold text-blue-600">Terdaftar</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tiket Terbayar</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-emerald-600 font-brand">{{ \App\Models\Pemesanan::where('status', 'paid')->count() }}</span>
                    <span class="text-xs font-semibold text-emerald-600">Aktif</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengajuan Refund</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-purple-600 font-brand">{{ \App\Models\Pemesanan::where('status', 'refund')->count() }}</span>
                    <span class="text-xs font-semibold text-purple-600">Menunggu</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengguna</span>
                <div class="mt-4 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900 font-brand">{{ \App\Models\User::count() }}</span>
                    <span class="text-xs font-semibold text-slate-500">Akun</span>
                </div>
            </div>
        </div>

        <!-- Banner Otoritas -->
        <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 font-brand">Otoritas Penuh Sistem</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Sebagai Administrator, Anda memiliki akses penuh untuk memantau pemesanan tiket seluruh destinasi, mengelola status akun pengguna, menyetujui pengembalian dana, serta menambahkan atau mengedit destinasi wisata.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                    Kelola Pengguna
                </a>
                <a href="{{ route('wisata.create') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow transition font-brand uppercase tracking-wider">
                    Tambah Wisata
                </a>
                <a href="{{ route('pemesanan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition font-brand uppercase tracking-wider border border-slate-300">
                    Semua Pemesanan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>