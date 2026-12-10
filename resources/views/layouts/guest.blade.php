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
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-950">
            <div>
                <a href="/">
                    <x-application-logo class="w-24 h-24 object-contain" style="width: 96px; height: 96px; object-fit: contain; display: block;" />
                </a>
            </div>

            <div class="login-card w-full sm:max-w-md mt-6 px-6 py-7 bg-white shadow-xl shadow-orange-500/10 overflow-hidden sm:rounded-2xl border-t-4 border-orange-500">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
