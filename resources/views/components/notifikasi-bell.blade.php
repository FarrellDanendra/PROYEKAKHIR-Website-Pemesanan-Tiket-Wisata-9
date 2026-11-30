@if (auth()->check() && !auth()->user()->hasRole('petugas'))
    @php
        $notifikasis = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();
        $unreadCount = $notifikasis->where('is_read', false)->count();
    @endphp

    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
        <button type="button" @click="open = !open"
                class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-[#1C3FAA] flex items-center justify-center transition border border-slate-200"
                title="Notifikasi">
            <i class="fas fa-bell text-sm"></i>
            @if ($unreadCount > 0)
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-blue-600 rounded-full ring-2 ring-white"></span>
            @endif
        </button>

        <div x-show="open" x-transition
             style="display: none;"
             class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
            <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="font-brand font-bold text-sm text-slate-800">Notifikasi</span>
                    @if ($unreadCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white">
                            {{ $unreadCount }} Baru
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    @if ($unreadCount > 0)
                        <form action="{{ route('notifikasi.read-all') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[11px] font-bold text-[#1C3FAA] hover:underline">
                                Baca Semua
                            </button>
                        </form>
                    @endif
                    @if ($notifikasis->count() > 0)
                        <form action="{{ route('notifikasi.destroy-all') }}" method="POST" onsubmit="return confirm('Hapus semua notifikasi?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] font-bold text-rose-600 hover:underline">
                                Hapus Semua
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                @forelse ($notifikasis as $notif)
                    <div class="flex items-start justify-between gap-2 px-4 py-3 hover:bg-blue-50/50 transition {{ !$notif->is_read ? 'bg-blue-50/30' : '' }}">
                        <a href="{{ route('notifikasi.read', $notif) }}" class="flex items-start gap-2.5 min-w-0 flex-1">
                            @if (!$notif->is_read)
                                <span class="w-2 h-2 mt-1.5 rounded-full bg-blue-600 shrink-0"></span>
                            @else
                                <span class="w-2 h-2 mt-1.5 rounded-full bg-slate-300 shrink-0"></span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-800">{{ $notif->judul }}</p>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-snug">{{ $notif->pesan }}</p>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </a>

                        <form action="{{ route('notifikasi.destroy', $notif) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus notifikasi" class="p-1.5 text-slate-400 hover:text-rose-600 transition rounded-lg hover:bg-rose-50">
                                <i class="fas fa-trash-alt text-[11px]"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-xs text-slate-400">
                        Belum ada notifikasi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif
