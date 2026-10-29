<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Dashboard Monitoring SmartPark ITH') }}
            </h2>
            <span class="text-xs font-semibold px-3 py-1 bg-green-100 text-green-700 rounded-full mt-2 sm:mt-0 w-max">
                ● Live Monitoring
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 1. KARTU STATISTIK RINGKASAN -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Total Slot -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Slot</p>
                        <h3 class="text-2xl font-black text-gray-800 mt-1">2 Slot</h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-between justify-center font-bold text-lg">
                        🅿️
                    </div>
                </div>

                <!-- Slot Terisi -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Terisi</p>
                        <h3 id="stat-terisi" class="text-2xl font-black text-red-600 mt-1">0</h3>
                    </div>
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center font-bold text-lg">
                        🚗
                    </div>
                </div>

                <!-- Slot Tersedia -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Tersedia</p>
                        <h3 id="stat-tersedia" class="text-2xl font-black text-emerald-600 mt-1">2</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">
                        ✅
                    </div>
                </div>
            </div>

            <!-- 2. STATUS KETERSEDIAAN UTAMA -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Status Ketersediaan Umum</p>
                <div id="general-status" class="inline-flex items-center gap-2 px-6 py-2 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-lg">
                    <span class="w-3 h-3 bg-emerald-500 rounded-full animate-ping"></span>
                    <span>MEMUAT SLOT...</span>
                </div>
            </div>

            <!-- 3. DETAIL SLOT PARKIR (SLOT A & SLOT B) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- SLOT A -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-bold text-gray-700">SLOT A</h4>
                        <span id="badge-slot-a" class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">
                            KOSONG
                        </span>
                    </div>
                    
                    <div class="bg-gray-50 border border-dashed border-gray-200 rounded-xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Plat Nomor Kendaraan</p>
                        <p id="plat-slot-a" class="text-2xl font-mono font-bold text-gray-800 tracking-wider">-</p>
                    </div>
                </div>

                <!-- SLOT B -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-bold text-gray-700">SLOT B</h4>
                        <span id="badge-slot-b" class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">
                            KOSONG
                        </span>
                    </div>

                    <div class="bg-gray-50 border border-dashed border-gray-200 rounded-xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Plat Nomor Kendaraan</p>
                        <p id="plat-slot-b" class="text-2xl font-mono font-bold text-gray-800 tracking-wider">-</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- SDK Firebase -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Konfigurasi Firebase SmartPark ITH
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

            // Inisialisasi Firebase
            if (!firebase.apps.length) {
                firebase.initializeApp(firebaseConfig);
            }
            const database = firebase.database();

            // Mendengarkan Perubahan Data Realtime
            database.ref('smartpark/slots').on('value', (snapshot) => {
                const data = snapshot.val();
                if (!data) return;

                let countTerisi = 0;

                // --- UPDATE SLOT A ---
                const slotA = data.slot_a || { status: 'KOSONG', plat: '-' };
                const badgeA = document.getElementById('badge-slot-a');
                const platA = document.getElementById('plat-slot-a');

                if (slotA.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeA.innerText = 'TERISI';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeA.innerText = 'KOSONG';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }
                platA.innerText = slotA.plat || '-';

                // --- UPDATE SLOT B ---
                const slotB = data.slot_b || { status: 'KOSONG', plat: '-' };
                const badgeB = document.getElementById('badge-slot-b');
                const platB = document.getElementById('plat-slot-b');

                if (slotB.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeB.innerText = 'TERISI';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeB.innerText = 'KOSONG';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }
                platB.innerText = slotB.plat || '-';

                // --- UPDATE STATISTIK ATAS ---
                const totalSlot = 2;
                const countTersedia = totalSlot - countTerisi;

                document.getElementById('stat-terisi').innerText = countTerisi;
                document.getElementById('stat-tersedia').innerText = countTersedia;

                // --- UPDATE BANNER STATUS UMUM ---
                const generalStatusEl = document.getElementById('general-status');
                if (countTersedia === 0) {
                    generalStatusEl.className = 'inline-flex items-center gap-2 px-6 py-2 rounded-full bg-rose-100 text-rose-700 font-extrabold text-lg';
                    generalStatusEl.innerHTML = '<span class="w-3 h-3 bg-rose-500 rounded-full animate-ping"></span><span>PARKIR PENUH</span>';
                } else {
                    generalStatusEl.className = 'inline-flex items-center gap-2 px-6 py-2 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-lg';
                    generalStatusEl.innerHTML = `<span class="w-3 h-3 bg-emerald-500 rounded-full animate-ping"></span><span>TERSEDIA (${countTersedia} SLOT)</span>`;
                }
            });
        });
    </script>
</x-app-layout>