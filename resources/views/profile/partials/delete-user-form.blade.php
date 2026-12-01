<section class="space-y-4">
    <header class="pb-4 border-b border-rose-100">
        <h2 class="font-brand text-lg font-bold text-rose-700 flex items-center gap-2">
            <i class="fas fa-user-times"></i>
            <span>Hapus Akun</span>
        </h2>
        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
            Setelah akun dihapus, seluruh data Anda akan terhapus permanen dan tidak dapat dipulihkan.
        </p>
    </header>

    <button type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="font-brand text-lg font-bold text-slate-900">
                Yakin ingin menghapus akun Anda?
            </h2>

            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">
                Tindakan ini bersifat permanen. Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-4">
                <label for="password" class="sr-only">Kata Sandi</label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Masukkan kata sandi Anda..."
                       class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                    Batal
                </button>

                <button type="submit"
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
