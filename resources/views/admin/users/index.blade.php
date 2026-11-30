<x-app-layout>
    <x-slot name="header">
        <span class="font-brand font-bold text-slate-800">Kelola Pengguna (Role &amp; Blokir)</span>
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-xl shadow-sm">
                <p class="text-sm font-semibold text-rose-800">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Filter Pengguna -->
        <div class="rubick-card p-6">
            <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="cari" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nama / Email</label>
                    <input type="text" name="cari" id="cari" value="{{ request('cari') }}" placeholder="Cari pengguna..."
                           class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                </div>

                <div>
                    <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Role</label>
                    <select name="role" id="role" class="w-full text-sm rounded-xl border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                        Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Pengguna -->
        <div class="rubick-card overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status Akun</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi Blokir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 text-sm font-bold text-slate-800">{{ $u->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $u->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if ($u->id === auth()->id())
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-[#1C3FAA] uppercase">
                                        {{ $u->roles->pluck('name')->first() ?? $u->role }}
                                    </span>
                                @else
                                    <form action="{{ route('admin.users.update-role', $u) }}" method="POST" class="flex items-center space-x-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="text-xs rounded-lg border-slate-300 bg-white text-slate-800 focus:border-[#1C3FAA] focus:ring-[#1C3FAA]">
                                            @php $currentRole = $u->roles->pluck('name')->first() ?? $u->role; @endphp
                                            @foreach ($roles as $r)
                                                <option value="{{ $r }}" {{ $currentRole === $r ? 'selected' : '' }}>
                                                    {{ ucfirst($r) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 bg-[#1C3FAA] hover:bg-blue-800 text-white text-xs font-bold rounded-lg transition">
                                            Simpan
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($u->is_blocked)
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-800">Diblokir</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">Aktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-right">
                                @if ($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-block', $u) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3.5 py-1.5 text-xs font-bold rounded-lg text-white transition {{ $u->is_blocked ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700' }}">
                                            {{ $u->is_blocked ? 'Buka Blokir' : 'Blokir Akun' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Akun Sendiri</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-sm">Tidak ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
