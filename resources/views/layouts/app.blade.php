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
            @keyframes rise-in { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
            .dashboard-shell > * { animation: rise-in .55s ease both; }
            .dashboard-shell > *:nth-child(2) { animation-delay: .08s; }
            .dashboard-shell > *:nth-child(3) { animation-delay: .16s; }
            .dashboard-shell > *:nth-child(4) { animation-delay: .24s; }
            .dashboard-shell .rounded-2xl, .dashboard-shell .rounded-3xl { transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
            .dashboard-shell .rounded-2xl:hover, .dashboard-shell .rounded-3xl:hover { transform: translateY(-3px); box-shadow: 0 18px 40px -24px rgba(15, 23, 42, .45); border-color: rgba(251, 146, 60, .45); }
            @media (prefers-reduced-motion: reduce) { .dashboard-shell > *, .dashboard-shell .rounded-2xl, .dashboard-shell .rounded-3xl { animation: none; transition: none; } }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="min-h-screen bg-slate-50">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                    <header class="border-b border-slate-200/80 bg-white shadow-sm">
                    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 md:py-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
