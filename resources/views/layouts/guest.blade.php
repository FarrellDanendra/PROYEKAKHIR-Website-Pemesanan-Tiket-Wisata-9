<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>mlaku.io - Pemesanan Tiket Wisata</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Roboto', sans-serif;
            }
            .font-heading {
                font-family: 'Jost', sans-serif;
            }
            .auth-bg {
                background: linear-gradient(135deg, rgba(19, 53, 123, 0.92), rgba(15, 23, 42, 0.95)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            }
        </style>
    </head>
    <body class="auth-bg min-h-screen flex items-center justify-center p-4 antialiased">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('wisata.index') }}" class="inline-block">
                    <span class="font-heading text-3xl font-extrabold text-white tracking-wide">
                        mlaku.io
                    </span>
                    <p class="text-xs uppercase tracking-widest text-blue-200 mt-1 font-medium">Sistem Pemesanan Tiket Destinasi</p>
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-10 border border-white/20 backdrop-blur-sm">
                {{ $slot }}
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('wisata.index') }}" class="text-xs text-blue-100 hover:text-white transition font-medium">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </body>
</html>
