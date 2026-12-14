<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPARK ITH - Smart Parking Kampus</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-SPARK.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: auto; }
        .rise-in, .rise-delay-1, .rise-delay-2 { animation: none !important; }
        body.site-static *, body.site-static *::before, body.site-static *::after {
            animation: none !important;
            transition: none !important;
        }
        body.site-static [class*="hover:-translate"], body.site-static [class*="hover:scale"] {
            transform: none !important;
        }
        body.site-static .rounded-3xl { border-radius: 1rem; }
        body.site-static .rounded-2xl { border-radius: .75rem; }
    </style>
</head>
<body class="site-static bg-slate-50 font-sans antialiased text-slate-800">
    <nav class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:h-20 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="SPARK ITH beranda">
                <img src="{{ asset('images/Logo-SPARK.png') }}" alt="Logo SPARK ITH" class="h-11 w-11 object-contain">
                <div class="hidden sm:block"><div class="text-lg font-black leading-tight text-slate-950">SPARK ITH</div><div class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">Smart Parking</div></div>
            </a>
            <div class="flex items-center gap-3">
                <a href="#download-aplikasi" class="hidden px-1.5 py-2 text-xs font-bold text-slate-600 sm:inline sm:px-2 sm:text-sm">Aplikasi Mobile</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-xl bg-orange-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-orange-700 sm:px-4 sm:py-2.5 sm:text-sm">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-1.5 py-2 text-xs font-bold text-slate-600 transition hover:text-orange-600 sm:px-2 sm:text-sm">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-slate-950 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800 sm:px-4 sm:py-2.5 sm:text-sm">Daftar Akun</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <main>
        <section class="relative overflow-hidden bg-slate-950">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-orange-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-96 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-4 py-14 sm:gap-12 sm:px-6 sm:py-20 lg:grid-cols-[1.08fr_.92fr] lg:gap-16 lg:px-8 lg:py-32">
                <div class="rise-in">
                    <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-orange-400/30 bg-orange-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-orange-200"><span class="h-2 w-2 rounded-full bg-orange-400"></span>Sistem parkir kampus</span>
                    <h1 class="max-w-3xl text-3xl font-black leading-tight text-white sm:text-5xl lg:text-[4.25rem]">Parkir lebih tertata, aktivitas kampus lebih lancar.</h1>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-slate-300 sm:mt-6 sm:text-lg sm:leading-8">SPARK ITH membantu mahasiswa dan civitas kampus mengelola pengalaman parkir dengan lebih praktis, aman, dan terhubung.</p>
                    <div class="mt-7 flex flex-col gap-3 sm:mt-8 sm:flex-row">
                        @if (Route::has('register'))<a href="{{ route('register') }}" class="rounded-xl bg-orange-500 px-6 py-3.5 text-center font-black text-white shadow-lg shadow-orange-500/20 transition hover:bg-orange-400">Mulai gunakan SPARK</a>@endif
                        <a href="#fitur" class="rounded-xl border border-slate-700 px-6 py-3.5 text-center font-bold text-slate-200 transition hover:border-slate-500 hover:bg-slate-800">Lihat fitur</a>
                    </div>
                </div>
                <div class="rise-in rise-delay-1 rounded-3xl border border-white/10 bg-white/[.07] p-3 shadow-2xl backdrop-blur sm:p-5 lg:p-6">
                    <div class="rounded-2xl bg-white p-4 sm:p-6 lg:p-7">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-5"><div><p class="text-xs font-bold uppercase tracking-wider text-orange-600">Portal mahasiswa</p><h2 class="mt-1 text-xl font-black text-slate-950">Semua kebutuhan parkir</h2></div><div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-xl">P</div></div>
                        <div class="space-y-3 pt-5">
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 font-black text-emerald-700">✓</div><div><p class="text-sm font-bold text-slate-800">Tandai lokasi kendaraan</p><p class="text-xs text-slate-500">Tidak lupa parkir di mana</p></div></div>
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-100 font-black text-orange-700">⌕</div><div><p class="text-sm font-bold text-slate-800">Akses informasi kendaraan</p><p class="text-xs text-slate-500">Terhubung dengan akunmu</p></div></div>
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-200 font-black text-slate-700">◆</div><div><p class="text-sm font-bold text-slate-800">Profil pengguna kampus</p><p class="text-xs text-slate-500">Data tersimpan lebih rapi</p></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative z-10 mx-auto -mt-5 max-w-7xl px-4 sm:-mt-8 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/5 sm:p-8 lg:p-10">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <span class="text-xs font-black uppercase tracking-[.2em] text-orange-600">Informasi publik</span>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Ketersediaan area parkir</h2>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">Lihat kondisi umum area parkir sebelum datang dan rencanakan perjalananmu dengan lebih nyaman.</p>
                    </div>
                    <div id="public-status" class="inline-flex self-start items-center gap-3 rounded-2xl bg-slate-100 px-4 py-3 text-sm font-black text-slate-600 md:self-auto md:px-5 md:py-4 md:text-base"><span class="h-3 w-3 rounded-full bg-slate-400"></span>Memuat status...</div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 border-t border-slate-100 pt-5 sm:max-w-md">
                    <div class="rounded-2xl bg-emerald-50 p-4"><span class="block text-xs font-bold uppercase tracking-wider text-emerald-700">Tersedia</span><strong id="public-available" class="mt-1 block text-3xl font-black text-emerald-800">-</strong></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Total slot</span><strong id="public-total" class="mt-1 block text-3xl font-black text-slate-800">3</strong></div>
                </div>
            </div>
        </section>

        <section id="download-aplikasi" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-8 overflow-hidden rounded-3xl border border-slate-200 bg-slate-950 p-6 text-white sm:p-10 lg:grid-cols-[1.15fr_.85fr] lg:items-center lg:p-14">
                <div>
                    <span class="text-xs font-black uppercase tracking-[.2em] text-orange-400">Pilihan akses</span>
                    <h2 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">Gunakan SPARK dari mana saja.</h2>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">Pantau ketersediaan parkir, simpan lokasi kendaraan, dan dapatkan informasi terbaru melalui website atau aplikasi mobile.</p>
                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        @if (config('services.mobile.android_url') || file_exists(public_path('downloads/spark-ith.apk')))
                            <a href="{{ route('mobile.download.android') }}" class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-orange-500/20 transition hover:bg-orange-400">Download Android (APK)</a>
                        @else
                            <span class="inline-flex min-h-[48px] items-center justify-center rounded-xl border border-slate-700 px-5 py-3 text-sm font-bold text-slate-400">Android segera tersedia</span>
                        @endif
                        @if (config('services.mobile.ios_url'))
                            <a href="{{ config('services.mobile.ios_url') }}" target="_blank" rel="noopener" class="inline-flex min-h-[48px] items-center justify-center rounded-xl border border-slate-600 px-5 py-3 text-sm font-black text-white">Download iOS</a>
                        @else
                            <span class="inline-flex min-h-[48px] items-center justify-center rounded-xl border border-slate-700 px-5 py-3 text-sm font-bold text-slate-400">iOS segera tersedia</span>
                        @endif
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 sm:p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-orange-400">Sebelum aplikasi tersedia</p>
                    <h3 class="mt-2 text-xl font-black">Tetap bisa dipakai lewat web</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-400">Website SPARK tetap responsif dan bisa dibuka dari browser HP tanpa instalasi.</p>
                    <a href="{{ route('login') }}" class="mt-5 inline-flex min-h-[44px] items-center rounded-xl bg-white px-4 py-2.5 text-sm font-black text-slate-950">Masuk ke website</a>
                </div>
            </div>
        </section>

        <section id="fitur" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="rise-in rise-delay-2 max-w-2xl"><span class="text-xs font-black uppercase tracking-[.2em] text-orange-600">Dibuat untuk civitas kampus</span><h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Fitur yang membantu kegiatanmu</h2><p class="mt-4 leading-7 text-slate-500">Login untuk mendapatkan pengalaman SmartPark yang lebih personal dan terintegrasi.</p></div>
            <div class="mt-8 grid gap-4 md:mt-10 md:grid-cols-3 md:gap-5">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:min-h-[220px] md:p-6"><div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-lg font-black text-orange-700">01</div><h3 class="mt-5 text-lg font-black text-slate-950">Pengingat lokasi parkir</h3><p class="mt-2 text-sm leading-6 text-slate-500">Tandai lokasi parkir kendaraanmu di dashboard agar lebih mudah ditemukan saat pulang kuliah.</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:min-h-[220px] md:p-6"><div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-black text-emerald-700">02</div><h3 class="mt-5 text-lg font-black text-slate-950">Identitas kendaraan</h3><p class="mt-2 text-sm leading-6 text-slate-500">Gunakan akun pribadi untuk mengelola informasi kendaraan dan identitas parkirmu dengan lebih teratur.</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:min-h-[220px] md:p-6"><div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-200 text-lg font-black text-slate-700">03</div><h3 class="mt-5 text-lg font-black text-slate-950">Akses sesuai peran</h3><p class="mt-2 text-sm leading-6 text-slate-500">Mahasiswa mendapat portal personal, sedangkan admin mendapat panel monitoring dan kontrol sistem.</p></article>
            </div>
        </section>

        <section class="mx-4 mb-20 overflow-hidden rounded-3xl bg-orange-600 sm:mx-6 lg:mx-auto lg:max-w-7xl"><div class="flex flex-col items-start justify-between gap-7 px-6 py-10 sm:px-10 lg:flex-row lg:items-center lg:px-14"><div><h2 class="text-2xl font-black text-white sm:text-3xl">Siap membuat parkir lebih praktis?</h2><p class="mt-2 text-orange-100">Buat akun kampus dan nikmati fitur personal SPARK ITH.</p></div>@if (Route::has('register'))<a href="{{ route('register') }}" class="shrink-0 rounded-xl bg-white px-6 py-3.5 font-black text-orange-700 transition hover:bg-orange-50">Daftar sekarang</a>@endif</div></section>
    </main>

    <footer class="border-t border-slate-200 bg-white py-7 text-center text-xs font-medium text-slate-400">&copy; {{ date('Y') }} SPARK ITH - Smart Parking Sistem Monitoring Parkir Cerdas</footer>

    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const firebaseConfig = {
                apiKey: "AIzaSyAVhAhvBvqthnuA6Wxk2pbdHUPkcisRJXs",
                authDomain: "smartpark-ith.firebaseapp.com",
                databaseURL: "https://smartpark-ith-default-rtdb.firebaseio.com",
                projectId: "smartpark-ith",
                storageBucket: "smartpark-ith.firebasestorage.app",
                messagingSenderId: "171661763721",
                appId: "1:171661763721:web:b284dfba58231906581258",
                measurementId: "G-98SRBK4T7D"
            };

            const statusEl = document.getElementById('public-status');
            const availableEl = document.getElementById('public-available');
            const totalEl = document.getElementById('public-total');
            const totalSlots = 3;

            try {
                if (!firebase.apps.length) firebase.initializeApp(firebaseConfig);
                firebase.database().ref('smartpark/slots').on('value', (snapshot) => {
                    const slots = snapshot.val() || {};
                    const occupied = ['slot_a', 'slot_b', 'slot_c'].filter((key) => String(slots[key]?.status || '').toUpperCase() === 'TERISI').length;
                    const available = totalSlots - occupied;
                    availableEl.innerText = available;
                    totalEl.innerText = totalSlots;

                    if (available === 0) {
                        statusEl.className = 'inline-flex shrink-0 items-center gap-3 rounded-2xl bg-rose-100 px-5 py-4 text-base font-black text-rose-700';
                        statusEl.innerHTML = '<span class="h-3 w-3 rounded-full bg-rose-500"></span>Parkir penuh';
                    } else if (available === 1) {
                        statusEl.className = 'inline-flex shrink-0 items-center gap-3 rounded-2xl bg-amber-100 px-5 py-4 text-base font-black text-amber-700';
                        statusEl.innerHTML = '<span class="h-3 w-3 rounded-full bg-amber-500"></span>Hampir penuh';
                    } else {
                        statusEl.className = 'inline-flex shrink-0 items-center gap-3 rounded-2xl bg-emerald-100 px-5 py-4 text-base font-black text-emerald-700';
                        statusEl.innerHTML = '<span class="h-3 w-3 rounded-full bg-emerald-500"></span>Masih tersedia';
                    }
                }, () => {
                    statusEl.innerHTML = '<span class="h-3 w-3 rounded-full bg-slate-400"></span>Status belum tersedia';
                });
            } catch (error) {
                statusEl.innerHTML = '<span class="h-3 w-3 rounded-full bg-slate-400"></span>Status belum tersedia';
            }
        });
    </script>
</body>
</html>
