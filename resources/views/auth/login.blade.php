<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="font-heading text-2xl font-bold text-gray-900">Masuk ke Akun Anda</h2>
        <p class="text-xs text-gray-500 mt-1">Silakan masukkan email dan kata sandi yang terdaftar</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition shadow-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">
                Kata Sandi
            </label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition shadow-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                <span class="ms-2 text-gray-600">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-blue-700 hover:underline font-medium">
                    Lupa Kata Sandi?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3.5 px-4 bg-blue-700 hover:bg-blue-800 active:bg-blue-900 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-700/25 transition duration-200 uppercase tracking-wider font-heading">
                Masuk
            </button>
        </div>

        <div class="text-center pt-4 border-t border-gray-100">
            <p class="text-xs text-gray-600">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-blue-700 font-bold hover:underline ms-1">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>