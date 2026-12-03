@php
    $isRegisterActive = ($activePanel ?? 'login') === 'register' || old('form_type') === 'register';
    $preserveRegisterOld = old('form_type') === 'register' || ($activePanel ?? 'login') === 'register';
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
    <div class="container {{ $isRegisterActive ? 'right-panel-active' : '' }}" id="container">
        <div class="form-container sign-up-container">
            <a href="{{ route('wisata.index') }}" class="card-corner-back card-corner-back-light mobile-only-corner">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <span class="card-corner-brand card-corner-brand-light">mlaku.io</span>
            <form id="register-form" method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <input type="hidden" name="form_type" value="register">
                <h1>Buat Akun Baru</h1>
                <input type="text" name="name" id="register-name" placeholder="Nama Lengkap"
                       value="{{ $preserveRegisterOld ? old('name') : '' }}"
                       minlength="3" maxlength="255"
                       pattern="[A-Za-zÀ-ÖØ-öø-ÿ\s]+"
                       title="Nama lengkap minimal 3 karakter dan hanya boleh berisi huruf serta spasi."
                       required autofocus autocomplete="name" />
                @if ($preserveRegisterOld)
                    @error('name')
                        <div class="error-message server-error" data-for="register-name">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register-name" style="display: none;"></div>

                <input type="email" name="email" id="register-email" placeholder="Email (@gmail.com)"
                       pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
                       title="Email wajib menggunakan domain @gmail.com (contoh: nama@gmail.com)."
                       value="{{ $preserveRegisterOld ? old('email') : '' }}" required autocomplete="username" />
                @if ($preserveRegisterOld)
                    @error('email')
                        <div class="error-message server-error" data-for="register-email">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register-email" style="display: none;"></div>

                <input type="text" name="no_telepon" id="register_no_telepon"
                       placeholder="Nomor Telepon / WhatsApp (08... / 62...)"
                       minlength="10" maxlength="15"
                       pattern="(08|62)[0-9]{8,13}"
                       title="Nomor telepon hanya boleh angka yang diawali 08 atau 62 dengan panjang 10 hingga 15 digit."
                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);"
                       value="{{ $preserveRegisterOld ? old('no_telepon') : '' }}" required />
                @if ($preserveRegisterOld)
                    @error('no_telepon')
                        <div class="error-message server-error" data-for="register_no_telepon">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register_no_telepon" style="display: none;"></div>

                <input type="text" name="alamat" id="register-alamat" placeholder="Alamat Lengkap"
                       maxlength="500"
                       value="{{ $preserveRegisterOld ? old('alamat') : '' }}" required />
                @if ($preserveRegisterOld)
                    @error('alamat')
                        <div class="error-message server-error" data-for="register-alamat">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register-alamat" style="display: none;"></div>

                <input type="password" name="password" id="register-password" placeholder="Kata Sandi (min. 8 karakter)"
                       minlength="8" required autocomplete="new-password" />
                @if ($preserveRegisterOld)
                    @error('password')
                        <div class="error-message server-error" data-for="register-password">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register-password" style="display: none;"></div>

                <input type="password" name="password_confirmation" id="register-password-confirmation"
                       placeholder="Konfirmasi Kata Sandi" minlength="8" required autocomplete="new-password" />
                @if ($preserveRegisterOld)
                    @error('password_confirmation')
                        <div class="error-message server-error" data-for="register-password-confirmation">{{ $message }}</div>
                    @enderror
                @endif
                <div class="error-message client-error" id="error-register-password-confirmation" style="display: none;"></div>

                <button type="submit">Daftar Sekarang</button>
                <div class="mobile-auth-switch">
                    Sudah punya akun?
                    <button type="button" class="mobile-switch-link" onclick="document.getElementById('container').classList.remove('right-panel-active')">Masuk di sini</button>
                </div>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <a href="{{ route('wisata.index') }}" class="card-corner-back card-corner-back-light">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <span class="card-corner-brand card-corner-brand-light mobile-only-corner">mlaku.io</span>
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

                <button type="submit">Masuk</button>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-password-link">Lupa kata sandi?</a>
                @endif
                <div class="mobile-auth-switch">
                    Belum punya akun?
                    <button type="button" class="mobile-switch-link" onclick="document.getElementById('container').classList.add('right-panel-active')">Daftar sekarang</button>
                </div>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <a href="{{ route('wisata.index') }}" class="card-corner-back card-corner-back-dark">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                    <h1>Selamat Datang Kembali!</h1>
                    <p>Sudah memiliki akun mlaku.io? Masuk sekarang untuk melihat tiket dan pesanan Anda.</p>
                    <button type="button" class="ghost" id="signIn">Masuk</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <span class="card-corner-brand card-corner-brand-dark">mlaku.io</span>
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
        const registerForm = document.getElementById('register-form');
        if (!registerForm) return;

        const fields = {
            name: document.getElementById('register-name'),
            email: document.getElementById('register-email'),
            phone: document.getElementById('register_no_telepon'),
            alamat: document.getElementById('register-alamat'),
            password: document.getElementById('register-password'),
            passwordConfirm: document.getElementById('register-password-confirmation'),
        };

        const setFieldError = (inputEl, message) => {
            if (!inputEl) return true;
            const errBox = document.getElementById('error-' + inputEl.id);
            const serverErr = registerForm.querySelector('.server-error[data-for="' + inputEl.id + '"]');
            if (serverErr) {
                serverErr.style.display = 'none';
            }

            if (message) {
                inputEl.setCustomValidity(message);
                if (errBox) {
                    errBox.textContent = message;
                    errBox.style.display = 'block';
                }
                return false;
            }

            inputEl.setCustomValidity('');
            if (errBox) {
                errBox.textContent = '';
                errBox.style.display = 'none';
            }
            return true;
        };

        const validators = {
            name: () => {
                const raw = fields.name.value;
                const val = raw.trim();
                if (!val) {
                    return setFieldError(fields.name, 'Nama lengkap wajib diisi dan tidak boleh hanya berisi spasi.');
                }
                if (val.length < 3) {
                    return setFieldError(fields.name, 'Nama lengkap minimal terdiri dari 3 karakter.');
                }
                if (!/^[A-Za-zÀ-ÖØ-öø-ÿ\s]+$/.test(val)) {
                    return setFieldError(fields.name, 'Nama lengkap hanya boleh berisi huruf dan spasi.');
                }
                return setFieldError(fields.name, '');
            },
            email: () => {
                const val = fields.email.value.trim().toLowerCase();
                if (!val) {
                    return setFieldError(fields.email, 'Alamat email wajib diisi dan tidak boleh hanya berisi spasi.');
                }
                if (!/^[a-z0-9._%+-]+@gmail\.com$/.test(val)) {
                    return setFieldError(fields.email, 'Email wajib menggunakan format domain @gmail.com (contoh: nama@gmail.com).');
                }
                return setFieldError(fields.email, '');
            },
            phone: () => {
                const val = fields.phone.value.trim();
                if (!val) {
                    return setFieldError(fields.phone, 'Nomor telepon atau WhatsApp wajib diisi.');
                }
                if (!/^(08|62)[0-9]{8,13}$/.test(val)) {
                    return setFieldError(fields.phone, 'Nomor telepon hanya boleh angka yang diawali 08 atau 62 dengan panjang 10 hingga 15 digit.');
                }
                return setFieldError(fields.phone, '');
            },
            alamat: () => {
                const val = fields.alamat.value.trim();
                if (!val) {
                    return setFieldError(fields.alamat, 'Alamat lengkap wajib diisi dan tidak boleh hanya berisi spasi.');
                }
                return setFieldError(fields.alamat, '');
            },
            password: () => {
                const val = fields.password.value;
                if (!val || val.trim() === '') {
                    return setFieldError(fields.password, 'Kata sandi wajib diisi dan tidak boleh hanya berisi spasi.');
                }
                if (val.length < 8) {
                    return setFieldError(fields.password, 'Kata sandi minimal terdiri dari 8 karakter.');
                }
                return setFieldError(fields.password, '');
            },
            passwordConfirm: () => {
                const val = fields.passwordConfirm.value;
                if (!val || val.trim() === '') {
                    return setFieldError(fields.passwordConfirm, 'Konfirmasi kata sandi wajib diisi.');
                }
                if (val !== fields.password.value) {
                    return setFieldError(fields.passwordConfirm, 'Konfirmasi kata sandi harus sama persis dengan kata sandi yang dimasukkan.');
                }
                return setFieldError(fields.passwordConfirm, '');
            },
        };

        let hasSubmitted = false;
        const interactedFields = new Set();

        Object.entries(fields).forEach(([key, el]) => {
            if (!el) return;
            el.addEventListener('input', () => {
                interactedFields.add(key);
                const errBox = document.getElementById('error-' + el.id);
                const hasVisibleError = errBox && errBox.style.display === 'block';
                if (hasSubmitted || hasVisibleError) {
                    validators[key]();
                    if (key === 'password' && fields.passwordConfirm && (hasSubmitted || interactedFields.has('passwordConfirm'))) {
                        validators.passwordConfirm();
                    }
                }
            });
            el.addEventListener('blur', () => {
                if (hasSubmitted || interactedFields.has(key)) {
                    validators[key]();
                }
            });
        });

        registerForm.addEventListener('submit', function (e) {
            hasSubmitted = true;
            const order = ['name', 'email', 'phone', 'alamat', 'password', 'passwordConfirm'];
            let firstInvalid = null;

            order.forEach((key) => {
                const isValid = validators[key]();
                if (!isValid && !firstInvalid) {
                    firstInvalid = fields[key];
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    });
    </script>
</body>
</html>
