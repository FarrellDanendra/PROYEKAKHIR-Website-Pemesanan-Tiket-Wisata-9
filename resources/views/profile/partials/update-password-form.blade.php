<section>
    <header class="pb-4 border-b border-slate-100">
        <h2 class="font-brand text-lg font-bold text-slate-900 flex items-center gap-2">
            <i class="fas fa-key text-[#13357B]"></i>
            <span>Ubah Kata Sandi</span>
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Gunakan kombinasi kata sandi yang kuat untuk menjaga keamanan akun mlaku.io Anda.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Kata Sandi Saat Ini
            </label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Kata Sandi Baru
            </label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Konfirmasi Kata Sandi Baru
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                Perbarui Kata Sandi
            </button>
        </div>
    </form>
</section>
