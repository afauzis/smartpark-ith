<x-app-layout>
    <x-slot name="header">
        <!-- CDN Tailwind CSS biar style visual langsung aktif sempurna -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Administrasi & Pemantauan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- BANNER STATUS UTAMA -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Panel Kontrol Admin
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Monitoring Parkir Kampus</h3>
                    <p class="text-slate-500 text-sm mt-1">Pemantauan status 3 slot, sensor LDR, dan lokasi plat kendaraan secara real-time.</p>
                </div>
                
                <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-slate-100 text-slate-600 font-extrabold text-xl shadow-inner">
                    <span>MEMUAT DATA...</span>
                </div>
            </div>

            <!-- STATISTIK RINGKAS (SLOT TERSEDIA VS TERISI) -->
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

            <!-- FITUR PENCARIAN PLAT NOMOR -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <label for="search-plat" class="block text-sm font-bold text-slate-700 mb-2">Pencarian Lokasi Parkir Kendaraan</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="text" id="search-plat" placeholder="Masukkan Plat Nomor (Contoh: DD 1234 AB)" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 uppercase font-bold text-slate-800">
                    <button onclick="cariPlatNomor()" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-sm">
                        Cari Plat
                    </button>
                </div>
                <div id="hasil-pencarian" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 hidden"></div>
            </div>

            <!-- CARDS TELEMETRI 3 SLOT PARKIR -->
            <div>
                <h3 class="text-lg font-bold text-slate-800 mb-4">Detail Telemetri Per Slot</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- SLOT A -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-black text-slate-800">SLOT A</span>
                            <span id="badge-slot-a" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="space-y-2 text-sm bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Plat Nomor:</span>
                                <b id="plat-slot-a" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Sensor LDR:</span>
                                <span id="ldr-slot-a" class="font-mono text-slate-700 font-bold">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- SLOT B -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-black text-slate-800">SLOT B</span>
                            <span id="badge-slot-b" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="space-y-2 text-sm bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Plat Nomor:</span>
                                <b id="plat-slot-b" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Sensor LDR:</span>
                                <span id="ldr-slot-b" class="font-mono text-slate-700 font-bold">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- SLOT C -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-black text-slate-800">SLOT C</span>
                            <span id="badge-slot-c" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                        </div>
                        <div class="space-y-2 text-sm bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Plat Nomor:</span>
                                <b id="plat-slot-c" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Sensor LDR:</span>
                                <span id="ldr-slot-c" class="font-mono text-slate-700 font-bold">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        let database;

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
            database = firebase.database();

            // SINKRONISASI REAL-TIME DENGAN FIREBASE (3 SLOT)
            database.ref('smartpark/slots').on('value', (snapshot) => {
                const data = snapshot.val();
                if (!data) return;

                let countTerisi = 0;

                // --- SLOT A ---
                const slotA = data.slot_a || { status: 'KOSONG', plat: '-', ldr: 0 };
                const badgeA = document.getElementById('badge-slot-a');
                document.getElementById('plat-slot-a').innerText = slotA.plat || '-';
                document.getElementById('ldr-slot-a').innerText = slotA.ldr || '0';
                if (slotA.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeA.innerText = 'TERISI';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeA.innerText = 'KOSONG';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }

                // --- SLOT B ---
                const slotB = data.slot_b || { status: 'KOSONG', plat: '-', ldr: 0 };
                const badgeB = document.getElementById('badge-slot-b');
                document.getElementById('plat-slot-b').innerText = slotB.plat || '-';
                document.getElementById('ldr-slot-b').innerText = slotB.ldr || '0';
                if (slotB.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeB.innerText = 'TERISI';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeB.innerText = 'KOSONG';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }

                // --- SLOT C ---
                const slotC = data.slot_c || { status: 'KOSONG', plat: '-', ldr: 0 };
                const badgeC = document.getElementById('badge-slot-c');
                document.getElementById('plat-slot-c').innerText = slotC.plat || '-';
                document.getElementById('ldr-slot-c').innerText = slotC.ldr || '0';
                if (slotC.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeC.innerText = 'TERISI';
                    badgeC.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeC.innerText = 'KOSONG';
                    badgeC.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }

                // KALKULASI RINGKAS 3 SLOT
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

        // FUNGSI PENCARIAN PLAT NOMOR
        function cariPlatNomor() {
            const inputPlat = document.getElementById('search-plat').value.trim().toUpperCase();
            const hasilEl = document.getElementById('hasil-pencarian');
            hasilEl.classList.remove('hidden');

            if (!inputPlat) {
                hasilEl.innerHTML = '<span class="text-rose-600">Harap masukkan plat nomor yang dicari.</span>';
                return;
            }

            database.ref('smartpark/slots').once('value').then((snapshot) => {
                const slots = snapshot.val();
                let ketemu = false;

                if (slots) {
                    for (const [slotKey, slotData] of Object.entries(slots)) {
                        if (slotData.plat && slotData.plat.toUpperCase() === inputPlat) {
                            const namaSlot = slotKey.replace('slot_', 'Slot ').toUpperCase();
                            hasilEl.innerHTML = `Kendaraan dengan Plat <b class="text-slate-900">${inputPlat}</b> ditemukan di <b class="text-indigo-600 font-black">${namaSlot}</b>.`;
                            ketemu = true;
                            break;
                        }
                    }
                }

                if (!ketemu) {
                    hasilEl.innerHTML = `Kendaraan dengan Plat <b class="text-slate-900">${inputPlat}</b> <span class="text-rose-600">tidak ditemukan di area parkir.</span>`;
                }
            });
        }
    </script>
</x-app-layout>