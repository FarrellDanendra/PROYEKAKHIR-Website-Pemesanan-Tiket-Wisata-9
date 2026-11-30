<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Kelola Kategori Wisata</span>
    </x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-800 font-brand">Daftar Kategori Destinasi</h2>
                <p class="text-xs text-slate-500">Kelompokkan destinasi wisata berdasarkan kategori yang tersedia.</p>
            </div>
            <a href="{{ route('kategori.create') }}" class="px-5 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition inline-flex items-center gap-2 self-start">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="rubick-card overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Slug</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah Destinasi</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($kategoris as $k)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 text-sm font-bold text-slate-800">{{ $k->nama }}</td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-500">{{ $k->slug }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#1C3FAA]">
                                    {{ $k->wisatas_count }} Wisata
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right space-x-3">
                                <a href="{{ route('kategori.edit', $k) }}" class="text-amber-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('kategori.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $kategoris->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
