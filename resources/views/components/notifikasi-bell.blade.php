@if (auth()->check() && !auth()->user()->hasRole('petugas'))
    @php
        $notifikasis = \App\Models\Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();
        $unreadCount = $notifikasis->where('is_read', false)->count();
    @endphp

    <div class="relative notif-bell-root" x-data="{ open: false }" @click.outside="open = false">
        <button type="button" @click="open = !open"
                class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-[#1C3FAA] flex items-center justify-center transition border border-slate-200"
                title="Notifikasi">
            <i class="fas fa-bell text-sm"></i>
            <span data-notif-dot class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-blue-600 rounded-full ring-2 ring-white"></span>
        </button>

        <div x-show="open" x-transition
             style="display: none;"
             class="fixed inset-x-3 top-20 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
            <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="font-brand font-bold text-sm text-slate-800">Notifikasi</span>
                    <span data-notif-badge class="{{ $unreadCount > 0 ? '' : 'hidden' }} px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white">
                        {{ $unreadCount }} Baru
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button"
                            data-notif-read-all
                            data-url="{{ route('notifikasi.read-all') }}"
                            class="{{ $unreadCount > 0 ? '' : 'hidden' }} text-[11px] font-bold text-[#1C3FAA] hover:underline">
                        Baca Semua
                    </button>
                    <button type="button"
                            data-notif-destroy-all
                            data-url="{{ route('notifikasi.destroy-all') }}"
                            class="{{ $notifikasis->count() > 0 ? '' : 'hidden' }} text-[11px] font-bold text-rose-600 hover:underline">
                        Hapus Semua
                    </button>
                </div>
            </div>

            <div data-notif-list class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                @forelse ($notifikasis as $notif)
                    <div data-notif-item data-unread="{{ !$notif->is_read ? '1' : '0' }}"
                         class="flex items-start justify-between gap-2 px-4 py-3 hover:bg-blue-50/50 transition {{ !$notif->is_read ? 'bg-blue-50/30' : '' }}">
                        <a href="{{ route('notifikasi.read', $notif) }}" class="flex items-start gap-2.5 min-w-0 flex-1">
                            <span data-notif-item-dot class="w-2 h-2 mt-1.5 rounded-full {{ !$notif->is_read ? 'bg-blue-600' : 'bg-slate-300' }} shrink-0"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-800">{{ $notif->judul }}</p>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-snug">{{ $notif->pesan }}</p>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </a>

                        <button type="button"
                                data-notif-destroy
                                data-url="{{ route('notifikasi.destroy', $notif) }}"
                                title="Hapus notifikasi"
                                class="shrink-0 p-1.5 text-slate-400 hover:text-rose-600 transition rounded-lg hover:bg-rose-50">
                            <i class="fas fa-trash-alt text-[11px]"></i>
                        </button>
                    </div>
                @empty
                    <div data-notif-empty class="px-4 py-8 text-center text-xs text-slate-400">
                        Belum ada notifikasi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @once
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            function refreshBellState(root) {
                const items = root.querySelectorAll('[data-notif-item]');
                const unreadItems = root.querySelectorAll('[data-notif-item][data-unread="1"]');
                const dot = root.querySelector('[data-notif-dot]');
                const badge = root.querySelector('[data-notif-badge]');
                const readAllBtn = root.querySelector('[data-notif-read-all]');
                const destroyAllBtn = root.querySelector('[data-notif-destroy-all]');
                const list = root.querySelector('[data-notif-list]');

                if (unreadItems.length > 0) {
                    if (dot) dot.classList.remove('hidden');
                    if (badge) {
                        badge.textContent = unreadItems.length + ' Baru';
                        badge.classList.remove('hidden');
                    }
                    if (readAllBtn) readAllBtn.classList.remove('hidden');
                } else {
                    if (dot) dot.classList.add('hidden');
                    if (badge) badge.classList.add('hidden');
                    if (readAllBtn) readAllBtn.classList.add('hidden');
                }

                if (items.length > 0) {
                    if (destroyAllBtn) destroyAllBtn.classList.remove('hidden');
                } else {
                    if (destroyAllBtn) destroyAllBtn.classList.add('hidden');
                    if (list && !list.querySelector('[data-notif-empty]')) {
                        const emptyEl = document.createElement('div');
                        emptyEl.setAttribute('data-notif-empty', '');
                        emptyEl.className = 'px-4 py-8 text-center text-xs text-slate-400';
                        emptyEl.textContent = 'Belum ada notifikasi.';
                        list.appendChild(emptyEl);
                    }
                }
            }

            async function sendNotifRequest(url, method) {
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) {
                    throw new Error('Gagal memproses notifikasi.');
                }
                return res.json();
            }

            document.addEventListener('click', async function (e) {
                const readAllBtn = e.target.closest('[data-notif-read-all]');
                if (readAllBtn) {
                    e.preventDefault();
                    const root = readAllBtn.closest('.notif-bell-root');
                    try {
                        const data = await sendNotifRequest(readAllBtn.dataset.url, 'POST');
                        root.querySelectorAll('[data-notif-item]').forEach((item) => {
                            item.setAttribute('data-unread', '0');
                            item.classList.remove('bg-blue-50/30');
                            const itemDot = item.querySelector('[data-notif-item-dot]');
                            if (itemDot) {
                                itemDot.classList.remove('bg-blue-600');
                                itemDot.classList.add('bg-slate-300');
                            }
                        });
                        refreshBellState(root);
                        if (window.showToast) window.showToast(data.message || 'Semua notifikasi telah ditandai dibaca.', 'success');
                    } catch (err) {
                        if (window.showToast) window.showToast('Gagal menandai semua notifikasi.', 'error');
                    }
                    return;
                }

                const destroyAllBtn = e.target.closest('[data-notif-destroy-all]');
                if (destroyAllBtn) {
                    e.preventDefault();
                    if (!confirm('Hapus semua notifikasi?')) return;
                    const root = destroyAllBtn.closest('.notif-bell-root');
                    try {
                        const data = await sendNotifRequest(destroyAllBtn.dataset.url, 'DELETE');
                        root.querySelectorAll('[data-notif-item]').forEach((item) => item.remove());
                        refreshBellState(root);
                        if (window.showToast) window.showToast(data.message || 'Semua notifikasi berhasil dihapus.', 'success');
                    } catch (err) {
                        if (window.showToast) window.showToast('Gagal menghapus semua notifikasi.', 'error');
                    }
                    return;
                }

                const destroyBtn = e.target.closest('[data-notif-destroy]');
                if (destroyBtn) {
                    e.preventDefault();
                    const root = destroyBtn.closest('.notif-bell-root');
                    const item = destroyBtn.closest('[data-notif-item]');
                    try {
                        const data = await sendNotifRequest(destroyBtn.dataset.url, 'DELETE');
                        if (item) item.remove();
                        refreshBellState(root);
                        if (window.showToast) window.showToast(data.message || 'Notifikasi berhasil dihapus.', 'success');
                    } catch (err) {
                        if (window.showToast) window.showToast('Gagal menghapus notifikasi.', 'error');
                    }
                }
            });
        });
        </script>
    @endonce
@endif
