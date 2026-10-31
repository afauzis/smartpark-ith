<x-app-layout>
    <x-slot name="header">
        <!-- CDN Tailwind CSS agar style visual langsung aktif sempurna -->
        <script src="https://cdn.tailwindcss.com"></script>

        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Mahasiswa & Dosen') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- BANNER STATUS UTAMA -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Portal Pengguna Kampus
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Ketersediaan Parkir Real-Time</h3>
                    <p class="text-slate-500 text-sm mt-1">Status ketersediaan 3 slot utama area parkir Institut Teknologi Bacharuddin Jusuf Habibie.</p>
                </div>
                
                <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-slate-100 text-slate-600 font-extrabold text-xl shadow-inner">
                    <span>MEMUAT DATA...</span>
                </div>
            </div>

            <!-- WIDGET PENANDA PARKIR PRIBADI (FITUR KHUSUS USER WITH AUTO-RESET 8 JAM) -->
            <div class="bg-indigo-900 rounded-3xl p-6 text-white shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-indigo-300 font-bold text-xs uppercase tracking-wider">Fitur Pengingat Lokasi</span>
                    <h4 class="text-xl font-extrabold mt-0.5">Tandai Posisi Parkir Kendaraan Anda</h4>
                    <p id="user-park-status" class="text-indigo-200 text-sm mt-1">Anda belum menandai slot tempat parkir Anda saat ini.</p>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select id="select-my-slot" class="px-4 py-2.5 bg-indigo-800 border border-indigo-700 text-white rounded-xl font-bold text-sm focus:ring-2 focus:ring-white">
                        <option value="">-- Pilih Slot Parkir --</option>
                        <option value="SLOT A">Slot A</option>
                        <option value="SLOT B">Slot B</option>
                        <option value="SLOT C">Slot C</option>
                    </select>
                    <button onclick="saveUserSlot()" class="px-5 py-2.5 bg-white hover:bg-indigo-50 text-indigo-900 font-black text-sm rounded-xl transition shadow-sm whitespace-nowrap">
                        Simpan
                    </button>
                    <button id="btn-clear-slot" onclick="clearUserSlot()" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl transition hidden whitespace-nowrap">
                        Selesai Parkir
                    </button>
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

            <!-- DENAH VISUAL 3 SLOT PARKIR -->
            <div>
                <h3 class="text-lg font-bold text-slate-800 mb-4">Pemantauan Detail Slot</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- SLOT A -->
                    <div id="card-slot-a" class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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

                    <!-- SLOT B -->
                    <div id="card-slot-b" class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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

                    <!-- SLOT C -->
                    <div id="card-slot-c" class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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

        </div>
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            checkSavedUserSlot();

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

            // SINKRONISASI REAL-TIME DENGAN FIREBASE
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

        // LOGIKA PENANDA SLOT PARKIR PRIBADI (AUTO-RESET 8 JAM)
        function saveUserSlot() {
            const selectedSlot = document.getElementById('select-my-slot').value;
            if (!selectedSlot) return;

            const now = new Date();
            const timeNowStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            localStorage.setItem('my_parked_slot', selectedSlot);
            localStorage.setItem('my_parked_time', timeNowStr);
            localStorage.setItem('my_parked_timestamp', now.getTime());

            checkSavedUserSlot();
        }

        function clearUserSlot() {
            localStorage.removeItem('my_parked_slot');
            localStorage.removeItem('my_parked_time');
            localStorage.removeItem('my_parked_timestamp');
            document.getElementById('select-my-slot').value = '';

            ['card-slot-a', 'card-slot-b', 'card-slot-c'].forEach(id => {
                const card = document.getElementById(id);
                if (card) card.classList.remove('ring-4', 'ring-indigo-500');
            });

            checkSavedUserSlot();
        }

        function checkSavedUserSlot() {
            const savedSlot = localStorage.getItem('my_parked_slot');
            const savedTime = localStorage.getItem('my_parked_time');
            const savedTimestamp = localStorage.getItem('my_parked_timestamp');

            const statusEl = document.getElementById('user-park-status');
            const clearBtn = document.getElementById('btn-clear-slot');

            if (savedSlot && savedTimestamp) {
                const now = new Date().getTime();
                const eightHoursInMs = 8 * 60 * 60 * 1000;

                // Cek Apakah Penanda Sudah Lewat dari 8 Jam
                if (now - parseInt(savedTimestamp) > eightHoursInMs) {
                    clearUserSlot();
                    return;
                }

                statusEl.innerHTML = `Kendaraan Anda ditandai di <b class="text-white underline">${savedSlot}</b> sejak pukul <b>${savedTime} WITA</b>.`;
                clearBtn.classList.remove('hidden');

                const targetCardId = 'card-slot-' + savedSlot.split(' ')[1].toLowerCase();
                ['card-slot-a', 'card-slot-b', 'card-slot-c'].forEach(id => {
                    const card = document.getElementById(id);
                    if (card) {
                        if (id === targetCardId) {
                            card.classList.add('ring-4', 'ring-indigo-500');
                        } else {
                            card.classList.remove('ring-4', 'ring-indigo-500');
                        }
                    }
                });
            } else {
                statusEl.innerText = 'Anda belum menandai slot tempat parkir Anda saat ini.';
                clearBtn.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>