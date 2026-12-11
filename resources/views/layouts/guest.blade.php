<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPARK ITH - Smart Parking') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/Logo-SPARK.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            @keyframes login-rise { from { opacity: 0; transform: translateY(18px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
            .login-card { animation: login-rise .5s ease both; }
            @media (prefers-reduced-motion: reduce) { .login-card { animation: none; } }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:px-6 bg-slate-950">
            <div class="mb-5 sm:mb-6">
                <a href="/" aria-label="Kembali ke halaman utama" class="block rounded-2xl p-2 transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 focus:ring-offset-slate-950">
                    <x-application-logo class="h-20 w-20 object-contain sm:h-24 sm:w-24" style="object-fit: contain; display: block;" />
                </a>
            </div>

            <div class="login-card w-full max-w-md rounded-3xl border-t-4 border-orange-500 bg-white px-5 py-6 shadow-2xl shadow-orange-500/10 sm:px-8 sm:py-8">
                {{ $slot }}
            </div>

            <a href="/" class="mt-5 text-sm font-semibold text-slate-400 transition hover:text-white focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 focus:ring-offset-slate-950">
                Kembali ke halaman utama
            </a>
        </div>
    </body>
</html>
