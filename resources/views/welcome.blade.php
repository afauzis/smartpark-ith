<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartPark ITH - Monitoring Parkir Kampus</title>

    <!-- Fonts & Tailwind CSS via CDN -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

    <!-- NAVIGATION BAR -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-md">
                        P
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg text-slate-900 leading-tight">SmartPark ITH</h1>
                        <p class="text-xs text-slate-500 font-medium">Sistem Monitoring Parkir Cerdas</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition">
                                Dashboard Saya
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-slate-600 hover:text-indigo-600 font-semibold text-sm transition">
                                Masuk (Login)
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl transition">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO / BANNER STATUS UTAMA -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                    Akses Publik / Guest
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900">Informasi Ketersediaan Slot Parkir</h2>
                <p class="text-slate-500 text-sm mt-1">Pantau ketersediaan area parkir kampus secara real-time sebelum Anda tiba.</p>
            </div>
            
            <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-slate-100 text-slate-600 font-extrabold text-xl shadow-inner">
                <span>MEMUAT DATA...</span>
            </div>
        </div>

        <!-- STATISTIK RINGKAS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 bg-emerald-50/80 border border-emerald-200/60 rounded-2xl flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Slot Tersedia</span>
                    <div id="stat-tersedia" class="text-4xl font-black text-emerald-800 mt-1">-</div>
                </div>
                <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-sm">
                    ✓
                </div>
            </div>

            <div class="p-6 bg-rose-50/80 border border-rose-200/60 rounded-2xl flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold text-rose-700 uppercase tracking-wider">Slot Terisi</span>
                    <div id="stat-terisi" class="text-4xl font-black text-rose-800 mt-1">-</div>
                </div>
                <div class="w-12 h-12 bg-rose-500 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-sm">
                    ✕
                </div>
            </div>
        </div>

        <!-- LAYOUT VISUAL 3 SLOT PARKIR -->
        <div>
            <h3 class="text-lg font-bold text-slate-800 mb-4">Denah Denotasi Parkir (3 Slot Utama)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- CARD SLOT A -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-xl font-black text-slate-800">SLOT A</span>
                            <span id="badge-slot-a" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="py-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                            <span id="icon-slot-a" class="text-4xl block mb-2">🚗</span>
                            <span id="text-slot-a" class="font-extrabold text-sm text-slate-600">MENGECEK...</span>
                        </div>
                    </div>
                </div>

                <!-- CARD SLOT B -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-xl font-black text-slate-800">SLOT B</span>
                            <span id="badge-slot-b" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="py-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                            <span id="icon-slot-b" class="text-4xl block mb-2">🚗</span>
                            <span id="text-slot-b" class="font-extrabold text-sm text-slate-600">MENGECEK...</span>
                        </div>
                    </div>
                </div>

                <!-- CARD SLOT C -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-xl font-black text-slate-800">SLOT C</span>
                            <span id="badge-slot-c" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="py-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                            <span id="icon-slot-c" class="text-4xl block mb-2">🚗</span>
                            <span id="text-slot-c" class="font-extrabold text-sm text-slate-600">MENGECEK...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-6 text-center text-xs text-slate-400 font-medium">
        &copy; 2026 SmartPark ITH - Institut Teknologi Bacharuddin Jusuf Habibie
    </footer>

    <!-- FIREBASE SDK -->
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

            if (!firebase.apps.length) {
                firebase.initializeApp(firebaseConfig);
            }
            const database = firebase.database();

            // Dengarkan Perubahan 3 Slot Parkir Secara Real-Time
            database.ref('smartpark/slots').on('value', (snapshot) => {
                const data = snapshot.val();
                if (!data) return;

                let countTerisi = 0;

                // --- SLOT A ---
                const slotA = data.slot_a || { status: 'KOSONG' };
                const badgeA = document.getElementById('badge-slot-a');
                const textA = document.getElementById('text-slot-a');
                const iconA = document.getElementById('icon-slot-a');
                if (slotA.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeA.innerText = 'TERISI';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                    textA.innerText = 'SLOT TERISI';
                    textA.className = 'font-extrabold text-sm text-rose-600';
                    iconA.style.opacity = '1';
                } else {
                    badgeA.innerText = 'KOSONG';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                    textA.innerText = 'SIAP DIGUNAKAN';
                    textA.className = 'font-extrabold text-sm text-emerald-600';
                    iconA.style.opacity = '0.2';
                }

                // --- SLOT B ---
                const slotB = data.slot_b || { status: 'KOSONG' };
                const badgeB = document.getElementById('badge-slot-b');
                const textB = document.getElementById('text-slot-b');
                const iconB = document.getElementById('icon-slot-b');
                if (slotB.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeB.innerText = 'TERISI';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                    textB.innerText = 'SLOT TERISI';
                    textB.className = 'font-extrabold text-sm text-rose-600';
                    iconB.style.opacity = '1';
                } else {
                    badgeB.innerText = 'KOSONG';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                    textB.innerText = 'SIAP DIGUNAKAN';
                    textB.className = 'font-extrabold text-sm text-emerald-600';
                    iconB.style.opacity = '0.2';
                }

                // --- SLOT C ---
                const slotC = data.slot_c || { status: 'KOSONG' };
                const badgeC = document.getElementById('badge-slot-c');
                const textC = document.getElementById('text-slot-c');
                const iconC = document.getElementById('icon-slot-c');
                if (slotC.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeC.innerText = 'TERISI';
                    badgeC.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                    textC.innerText = 'SLOT TERISI';
                    textC.className = 'font-extrabold text-sm text-rose-600';
                    iconC.style.opacity = '1';
                } else {
                    badgeC.innerText = 'KOSONG';
                    badgeC.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                    textC.innerText = 'SIAP DIGUNAKAN';
                    textC.className = 'font-extrabold text-sm text-emerald-600';
                    iconC.style.opacity = '0.2';
                }

                // --- KALKULASI RINGKAS ---
                const totalSlot = 3;
                const countTersedia = totalSlot - countTerisi;

                document.getElementById('stat-terisi').innerText = countTerisi;
                document.getElementById('stat-tersedia').innerText = countTersedia;

                const generalStatusEl = document.getElementById('general-status');
                if (countTersedia === 0) {
                    generalStatusEl.className = 'inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-rose-100 text-rose-700 font-extrabold text-xl shadow-sm';
                    generalStatusEl.innerHTML = '<span class="w-3.5 h-3.5 bg-rose-500 rounded-full animate-ping"></span><span>PARKIR PENUH</span>';
                } else {
                    generalStatusEl.className = 'inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-xl shadow-sm';
                    generalStatusEl.innerHTML = `<span class="w-3.5 h-3.5 bg-emerald-500 rounded-full animate-ping"></span><span>TERSEDIA (${countTersedia} SLOT)</span>`;
                }
            });
        });
    </script>
</body>
</html>