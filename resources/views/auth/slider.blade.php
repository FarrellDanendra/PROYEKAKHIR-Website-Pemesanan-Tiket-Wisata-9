@php
    $isRegisterActive = ($activePanel ?? 'login') === 'register' || old('form_type') === 'register';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isRegisterActive ? 'Daftar Akun' : 'Masuk Akun' }} - mlaku.io</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
</head>
<body>
    <div class="auth-top-bar">
        <a href="{{ route('wisata.index') }}" class="back-home-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="auth-brand-label">mlaku.io</span>
    </div>

    <div class="container {{ $isRegisterActive ? 'right-panel-active' : '' }}" id="container">
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="form_type" value="register">
                <h1>Buat Akun Baru</h1>
                <input type="text" name="name" id="register-name" placeholder="Nama Lengkap" value="{{ old('form_type') === 'register' ? old('name') : '' }}"
                       pattern="[A-Za-z\s.'\-,]+" title="Nama lengkap hanya boleh berisi huruf, spasi, dan tanda baca nama yang wajar."
                       required autofocus autocomplete="name" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="email" name="email" placeholder="Email (@gmail.com)"
                       pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
                       title="Email wajib menggunakan domain @gmail.com (contoh: pengguna@gmail.com)."
                       value="{{ old('form_type') === 'register' ? old('email') : '' }}" required autocomplete="username" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="text" name="no_telepon" id="register_no_telepon"
                       placeholder="Nomor Telepon (contoh: 081234567890)"
                       minlength="12" maxlength="13"
                       pattern="(08[1-9][0-9]{9,10}|628[1-9][0-9]{8,9})"
                       title="Nomor telepon harus 12-13 digit angka valid (contoh: 081234567890) dan bukan angka berulang."
                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
                       value="{{ old('form_type') === 'register' ? old('no_telepon') : '' }}" required />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('no_telepon')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="text" name="alamat" placeholder="Alamat Lengkap" value="{{ old('form_type') === 'register' ? old('alamat') : '' }}" required />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('alamat')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="password" name="password" placeholder="Kata Sandi" required autocomplete="new-password" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" required autocomplete="new-password" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <button type="submit">Daftar Sekarang</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="form_type" value="login">
                <h1>Masuk Akun</h1>

                @if (session('status'))
                    <div class="status-message">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="error-message">{{ session('error') }}</div>
                @endif

                <input type="email" name="email" placeholder="Alamat Email"
                       value="{{ old('form_type') !== 'register' ? old('email') : '' }}" required autofocus autocomplete="username" />
                @if (old('form_type') !== 'register' && ($activePanel ?? 'login') !== 'register')
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="password" name="password" placeholder="Kata Sandi" required autocomplete="current-password" />
                @if (old('form_type') !== 'register' && ($activePanel ?? 'login') !== 'register')
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
                <button type="submit">Masuk</button>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Selamat Datang Kembali!</h1>
                    <p>Sudah memiliki akun mlaku.io? Masuk sekarang untuk melihat tiket dan pesanan Anda.</p>
                    <button type="button" class="ghost" id="signIn">Masuk</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Halo, Wisatawan!</h1>
                    <p>Daftarkan diri Anda di mlaku.io dan mulai rencanakan perjalanan wisata dengan mudah.</p>
                    <button type="button" class="ghost" id="signUp">Daftar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const phoneInput = document.getElementById('register_no_telepon');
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
</body>
</html>
