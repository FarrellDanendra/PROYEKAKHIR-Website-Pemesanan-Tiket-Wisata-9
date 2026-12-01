<section>
    <header class="pb-4 border-b border-slate-100">
        <h2 class="font-brand text-lg font-bold text-slate-900 flex items-center gap-2">
            <i class="fas fa-user-edit text-[#13357B]"></i>
            <span>Informasi Profil Saya</span>
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Perbarui nama lengkap, alamat email (@gmail.com), nomor telepon aktif, dan alamat Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" required autofocus autocomplete="name"
                   value="{{ old('name', $user->name) }}"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Alamat Email (@gmail.com) <span class="text-red-500">*</span>
            </label>
            <input id="email" name="email" type="email" required autocomplete="username"
                   pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
                   title="Email wajib menggunakan domain @gmail.com (contoh: pengguna@gmail.com)."
                   value="{{ old('email', $user->email) }}"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200">
                    <p class="text-xs text-amber-800">
                        Alamat email Anda belum terverifikasi.
                        <button form="send-verification" class="underline font-bold text-[#13357B] hover:text-blue-900 ml-1">
                            Kirim ulang email verifikasi
                        </button>
                    </p>
                </div>
            @endif
        </div>

        <div>
            <label for="no_telepon" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Nomor Telepon (12-13 digit)
            </label>
            <input id="no_telepon" name="no_telepon" type="text"
                   minlength="12" maxlength="13"
                   pattern="(08[1-9][0-9]{9,10}|628[1-9][0-9]{8,9})"
                   title="Nomor telepon harus 12-13 digit angka valid (contoh: 081234567890) dan bukan angka berulang."
                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
                   value="{{ old('no_telepon', $user->no_telepon) }}"
                   placeholder="Contoh: 081234567890"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]" />
            <p class="mt-1 text-[11px] text-slate-400">Gunakan nomor HP aktif (bukan angka berulang seperti 1111111111111).</p>
            <x-input-error class="mt-1.5" :messages="$errors->get('no_telepon')" />
        </div>

        <div>
            <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                Alamat Lengkap
            </label>
            <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap Anda..."
                      class="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-800 text-sm shadow-sm focus:border-[#13357B] focus:ring-[#13357B]">{{ old('alamat', $user->alamat) }}</textarea>
            <x-input-error class="mt-1.5" :messages="$errors->get('alamat')" />
        </div>

        <div class="pt-3 flex items-center gap-4">
            <button type="submit"
                    class="px-6 py-2.5 bg-[#13357B] hover:bg-blue-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const phoneInput = document.getElementById('no_telepon');
        if (phoneInput) {
            const validatePhone = () => {
                const val = phoneInput.value.trim();
                if (!val) {
                    phoneInput.setCustomValidity('');
                    return;
                }
                const uniqueCount = new Set(val.split('')).size;
                const asc = '01234567890123456789';
                const desc = '98765432109876543210';
                if (uniqueCount < 4 || /(\d)\1{5,}/.test(val) || asc.includes(val) || desc.includes(val)) {
                    phoneInput.setCustomValidity('Nomor telepon tidak boleh berupa angka berulang atau deret tidak wajar.');
                } else {
                    phoneInput.setCustomValidity('');
                }
            };
            phoneInput.addEventListener('input', validatePhone);
            validatePhone();
        }
    });
    </script>
</section>
