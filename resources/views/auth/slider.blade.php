@php
    $isRegisterActive = ($activePanel ?? 'login') === 'register' || old('form_type') === 'register';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pemesanan Tiket Wisata') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
</head>
<body>
    <div class="container {{ $isRegisterActive ? 'right-panel-active' : '' }}" id="container">
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="form_type" value="register">
                <h1>Create Account</h1>
                <span>or use your email for registration</span>
                <input type="text" name="name" placeholder="Name" value="{{ old('form_type') === 'register' ? old('name') : '' }}" required autofocus autocomplete="name" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="email" name="email" placeholder="Email" value="{{ old('form_type') === 'register' ? old('email') : '' }}" required autocomplete="username" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="text" name="no_telepon" placeholder="No. Telepon (12-13 digit)" minlength="12" maxlength="13" pattern="[0-9]{12,13}"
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

                <input type="password" name="password" placeholder="Password" required autocomplete="new-password" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="password" name="password_confirmation" placeholder="Confirm Password" required autocomplete="new-password" />
                @if (old('form_type') === 'register' || ($activePanel ?? 'login') === 'register')
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <button type="submit">Sign Up</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="form_type" value="login">
                <h1>Sign in</h1>
                <span>or use your account</span>

                @if (session('status'))
                    <div class="status-message">{{ session('status') }}</div>
                @endif

                <input type="email" name="email" placeholder="Email" value="{{ old('form_type') !== 'register' ? old('email') : '' }}" required autofocus autocomplete="username" />
                @if (old('form_type') !== 'register' && ($activePanel ?? 'login') !== 'register')
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
                @if (old('form_type') !== 'register' && ($activePanel ?? 'login') !== 'register')
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                @endif

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot your password?</a>
                @endif
                <button type="submit">Sign In</button>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with us please login with your personal info</p>
                    <button type="button" class="ghost" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your personal details and start journey with us</p>
                    <button type="button" class="ghost" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
