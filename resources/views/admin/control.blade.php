<x-app-layout>
    <x-slot name="header">
        <!-- CDN Tailwind CSS biar style visual langsung aktif sempurna -->
        <script src="https://cdn.tailwindcss.com"></script>

        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Panel Kontrol Gerbang & Riwayat') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 dashboard-shell">

            <!-- BANNER UTAMA -->
            <div class="bg-white rounded-3xl p-5 md:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-5 md:gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-amber-50 text-amber-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Manual Override & Operations
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Kontrol Palang & Servo Gerbang</h3>
                    <p class="text-slate-500 text-sm mt-1">Kelola pergerakan gerbang parkir secara manual dan pantau eksekusi perintah ke hardware.</p>
                </div>
                
                <div class="inline-flex w-full md:w-auto items-center justify-between gap-3 px-4 md:px-6 py-3 rounded-2xl bg-slate-100 border border-slate-200">
                    <span class="text-xs font-bold text-slate-500 uppercase">Status Palang:</span>
                    <span id="status-gerbang-text" class="font-black text-xl text-slate-800 uppercase">MEMUAT...</span>
                </div>
            </div>

            <!-- KONTROL UTAMA SERVO GERBANG -->
            <div class="bg-white rounded-3xl p-5 md:p-8 border border-slate-200 shadow-sm space-y-5 md:space-y-6">
                <h4 class="text-lg font-extrabold text-slate-800">Eksekusi Perintah Gerbang</h4>
                <p class="text-slate-500 text-sm">Klik tombol di bawah untuk membuka atau menutup gerbang via Firebase ke ESP32.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- TOMBOL BUKA -->
                    <button onclick="setGerbang('OPEN', true)" class="min-h-[56px] touch-manipulation py-4 px-4 md:px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm md:text-lg rounded-2xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-3">
                        <span class="text-2xl">🔓</span> BUKA GERBANG (OPEN)
                    </button>

                    <!-- TOMBOL TUTUP -->
                    <button onclick="setGerbang('CLOSE')" class="min-h-[56px] touch-manipulation py-4 px-4 md:px-6 bg-rose-600 hover:bg-rose-700 text-white font-black text-sm md:text-lg rounded-2xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-3">
                        <span class="text-2xl">🔒</span> TUTUP GERBANG (CLOSE)
                    </button>
                </div>

                <div class="p-4 bg-amber-50 border border-amber-200/60 rounded-xl flex items-start gap-3 text-xs text-amber-800 font-medium">
                    <span class="text-base">⚠️</span>
                    <span><b>Override admin:</b> Perintah buka/tutup manual ini dapat membuka gerbang meskipun seluruh slot terisi. Perintah akan langsung mengubah node Firebase `smartpark/gate` dan menggerakkan motor servo.</span>
                </div>
            </div>

            <!-- TABEL LOG AKTIVITAS GERBANG -->
            <div class="bg-white rounded-3xl p-5 md:p-8 border border-slate-200 shadow-sm space-y-4">
                <h4 class="text-lg font-extrabold text-slate-800">Log Aktivitas Gerbang</h4>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 uppercase text-xs font-bold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 rounded-l-xl">Waktu</th>
                                <th class="px-6 py-4">Status Gerbang</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4 rounded-r-xl">Aksi Perubahan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 text-slate-900 font-bold">Real-time (Live)</td>
                                <td class="px-6 py-4">
                                    <span id="badge-gate-log" class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">MENUNGGU</span>
                                </td>
                                <td class="px-6 py-4">Sinkronisasi Otomatis Firebase</td>
                                <td class="px-6 py-4 text-slate-400 text-xs">Aktif</td>
                            </tr>
                        </tbody>
                    </table>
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
            setProfessionalGateIcons();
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

            // Dengarkan Status Gerbang Servo
            database.ref('smartpark/gate').on('value', (snapshot) => {
                const gateVal = snapshot.val() || 'CLOSE';
                const statusEl = document.getElementById('status-gerbang-text');
                const badgeLog = document.getElementById('badge-gate-log');
                
                statusEl.innerText = gateVal;
                badgeLog.innerText = gateVal;

                if (gateVal.toUpperCase() === 'OPEN') {
                    statusEl.className = 'font-black text-xl text-emerald-600 uppercase';
                    badgeLog.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                } else {
                    statusEl.className = 'font-black text-xl text-rose-600 uppercase';
                    badgeLog.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                }
            });
        });

        function setProfessionalGateIcons() {
            const buttons = document.querySelectorAll('button span.text-2xl');
            const openIcon = '<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h11m0 0-4-4m4 4-4 4M20 5v14"/></svg>';
            const closeIcon = '<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-4-4 4 4-4 4M4 5v14"/></svg>';
            if (buttons[0]) buttons[0].outerHTML = openIcon;
            if (buttons[1]) buttons[1].outerHTML = closeIcon;
        }

        // Push Perubahan Gerbang ke Firebase
        async function setGerbang(status, override = false) {
            const buttons = document.querySelectorAll('button[onclick^="setGerbang"]');
            buttons.forEach(button => { button.disabled = true; button.classList.add('opacity-60', 'cursor-wait'); });

            try {
                const response = await fetch('{{ route('admin.gate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ status, override }),
                });

                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Perintah gerbang gagal dikirim.');
            } catch (error) {
                window.alert(error.message || 'Perintah gerbang gagal dikirim.');
            } finally {
                buttons.forEach(button => { button.disabled = false; button.classList.remove('opacity-60', 'cursor-wait'); });
            }
        }
    </script>
</x-app-layout>
