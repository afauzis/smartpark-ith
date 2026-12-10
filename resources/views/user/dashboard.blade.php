<x-app-layout>
    <x-slot name="header">
        <!-- CDN Tailwind CSS agar style visual langsung aktif sempurna -->
        <script src="https://cdn.tailwindcss.com"></script>

        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Mahasiswa & Dosen') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 dashboard-shell">

            <!-- BANNER STATUS UTAMA -->
            <div class="bg-white rounded-3xl p-5 md:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-5 md:gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-orange-50 text-orange-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Portal Pengguna Kampus
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Ketersediaan Parkir Real-Time</h3>
                    <p class="text-slate-500 text-sm mt-1">Status ketersediaan 3 slot utama area parkir Institut Teknologi Bacharuddin Jusuf Habibie.</p>
                </div>
                
                <div id="general-status" class="inline-flex items-center gap-3 px-5 md:px-8 py-3 rounded-full bg-slate-100 text-slate-600 font-extrabold text-base md:text-xl shadow-inner">
                    <span>MEMUAT DATA...</span>
                </div>
            </div>

            <!-- WIDGET PENANDA PARKIR PRIBADI -->
            <div class="bg-slate-950 rounded-3xl p-5 md:p-6 text-white shadow-md border border-slate-800">
                <div>
                    <span class="text-orange-300 font-bold text-xs uppercase tracking-wider">Fitur Pengingat Lokasi</span>
                    <h4 class="text-xl font-extrabold mt-0.5">Simpan lokasi parkir dalam satu klik</h4>
                    <p id="user-park-status" class="text-slate-300 text-sm mt-1">Pilih slot tempat kendaraanmu diparkir.</p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <button onclick="saveUserSlot('SLOT A')" class="min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot A</span></button>
                    <button onclick="saveUserSlot('SLOT B')" class="min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot B</span></button>
                    <button onclick="saveUserSlot('SLOT C')" class="min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot C</span></button>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button id="btn-clear-slot" onclick="clearUserSlot()" class="hidden rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-700">Selesai parkir</button>
                    <span class="text-xs text-slate-400">Lokasi tersimpan di perangkat ini selama maksimal 8 jam.</span>
                </div>
            </div>

            <!-- NAVIGASI DASHBOARD -->
            <div class="sticky top-16 z-30 rounded-2xl border border-slate-200 bg-white/95 p-2 shadow-sm backdrop-blur" role="tablist" aria-label="Navigasi dashboard">
                <div class="grid grid-cols-3 gap-2">
                    <button id="tab-slot" onclick="switchDashboardTab('slot')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl bg-slate-950 px-2 py-3 text-xs font-black text-white transition sm:px-4 sm:text-sm" role="tab" aria-selected="true">Slot Parkir</button>
                    <button id="tab-history" onclick="switchDashboardTab('history')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl px-2 py-3 text-xs font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:text-sm" role="tab" aria-selected="false">Riwayat</button>
                    <button id="tab-info" onclick="switchDashboardTab('info')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl px-2 py-3 text-xs font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:text-sm" role="tab" aria-selected="false">Informasi</button>
                </div>
            </div>

            <!-- RIWAYAT DAN NOTIFIKASI PERSONAL -->
            <div id="history-panel" class="hidden grid grid-cols-1 gap-6 lg:grid-cols-2" role="tabpanel">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><div class="flex items-center justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-orange-600">Aktivitas pribadi</span><h4 class="mt-1 text-lg font-black text-slate-900">Riwayat parkir</h4></div><span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500">Perangkat ini</span></div><div id="parking-history" class="mt-5 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada riwayat parkir.</p></div></div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><div class="flex items-center justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Informasi sistem</span><h4 class="mt-1 text-lg font-black text-slate-900">Notifikasi</h4></div><span id="notification-count" class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-black text-emerald-700">0 baru</span></div><div id="parking-notifications" class="mt-5 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Notifikasi akan muncul saat ada aktivitas parkir.</p></div></div>
            </div>

            <div id="info-panel" class="hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm" role="tabpanel">
                <div class="flex items-start gap-4"><div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-black text-emerald-700">i</div><div><span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Informasi sistem</span><h4 class="mt-1 text-lg font-black text-slate-900">Cara menggunakan SmartPark</h4><p class="mt-2 text-sm leading-6 text-slate-500">Pilih slot pada tab Slot Parkir untuk menyimpan lokasi kendaraan. Gunakan tombol Selesai parkir setelah meninggalkan area. Data pengingat dan notifikasi tersimpan di perangkat ini.</p></div></div>
                <div class="mt-6 grid gap-3 md:grid-cols-3"><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">01</p><p class="mt-1 text-sm font-bold text-slate-800">Pilih lokasi</p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">02</p><p class="mt-1 text-sm font-bold text-slate-800">Ingat posisi kendaraan</p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">03</p><p class="mt-1 text-sm font-bold text-slate-800">Tandai selesai saat keluar</p></div></div>
            </div>

            <!-- STATISTIK RINGKAS -->
            <div id="slot-panel" class="space-y-8" role="tabpanel">
            <div class="grid grid-cols-2 gap-3 md:gap-6">
                <div class="p-4 md:p-6 bg-emerald-50/80 border border-emerald-200/60 rounded-2xl flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Slot Tersedia</span>
                        <div id="stat-tersedia" class="text-4xl font-black text-emerald-800 mt-1">-</div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-sm">
                        ✓
                    </div>
                </div>

                <div class="p-4 md:p-6 bg-rose-50/80 border border-rose-200/60 rounded-2xl flex justify-between items-center">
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
                    <div id="card-slot-a" class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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
                    <div id="card-slot-b" class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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
                    <div id="card-slot-c" class="bg-white rounded-2xl p-4 md:p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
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
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            checkSavedUserSlot();
            renderParkingHistory();
            renderParkingNotifications();
            setProfessionalVehicleIcons();
            switchDashboardTab('slot');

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
        function saveUserSlot(selectedSlot) {
            if (!selectedSlot) return;

            const now = new Date();
            const timeNowStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            localStorage.setItem('my_parked_slot', selectedSlot);
            localStorage.setItem('my_parked_time', timeNowStr);
            localStorage.setItem('my_parked_timestamp', now.getTime());
            addParkingHistory(selectedSlot, 'Masuk');
            addParkingNotification(`Lokasi kendaraan disimpan di ${selectedSlot}.`);

            checkSavedUserSlot();
            renderParkingHistory();
            renderParkingNotifications();
        }

        function clearUserSlot() {
            const savedSlot = localStorage.getItem('my_parked_slot');
            localStorage.removeItem('my_parked_slot');
            localStorage.removeItem('my_parked_time');
            localStorage.removeItem('my_parked_timestamp');
            ['card-slot-a', 'card-slot-b', 'card-slot-c'].forEach(id => {
                const card = document.getElementById(id);
                if (card) card.classList.remove('ring-4', 'ring-orange-500');
            });

            checkSavedUserSlot();
            if (savedSlot) {
                addParkingHistory(savedSlot, 'Selesai');
                addParkingNotification('Sesi parkir telah ditandai selesai.');
            }
            renderParkingHistory();
            renderParkingNotifications();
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
                            card.classList.add('ring-4', 'ring-orange-500');
                        } else {
                            card.classList.remove('ring-4', 'ring-orange-500');
                        }
                    }
                });
            } else {
                statusEl.innerText = 'Anda belum menandai slot tempat parkir Anda saat ini.';
                clearBtn.classList.add('hidden');
            }
        }

        function addParkingHistory(slot, action) {
            const history = JSON.parse(localStorage.getItem('parking_history') || '[]');
            history.unshift({ slot, action, time: new Date().toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) });
            localStorage.setItem('parking_history', JSON.stringify(history.slice(0, 8)));
        }

        function addParkingNotification(message) {
            const notifications = JSON.parse(localStorage.getItem('parking_notifications') || '[]');
            notifications.unshift({ message, time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) });
            localStorage.setItem('parking_notifications', JSON.stringify(notifications.slice(0, 5)));
        }

        function renderParkingHistory() {
            const target = document.getElementById('parking-history');
            if (!target) return;
            const history = JSON.parse(localStorage.getItem('parking_history') || '[]');
            target.innerHTML = history.length ? history.map(item => `
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                    <div><p class="text-sm font-bold text-slate-800">${item.action} - ${item.slot}</p><p class="text-xs text-slate-500">${item.time}</p></div>
                    <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700">Tersimpan</span>
                </div>`).join('') : '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada riwayat parkir.</p>';
        }

        function renderParkingNotifications() {
            const target = document.getElementById('parking-notifications');
            const count = document.getElementById('notification-count');
            if (!target) return;
            const notifications = JSON.parse(localStorage.getItem('parking_notifications') || '[]');
            if (count) count.innerText = `${notifications.length} baru`;
            target.innerHTML = notifications.length ? notifications.map(item => `
                <div class="rounded-xl border-l-4 border-emerald-500 bg-emerald-50 px-4 py-3"><p class="text-sm font-semibold text-emerald-900">${item.message}</p><p class="mt-1 text-xs text-emerald-700">${item.time}</p></div>`).join('') : '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Notifikasi akan muncul saat ada aktivitas parkir.</p>';
        }

        function setProfessionalVehicleIcons() {
            const icon = '<svg class="mx-auto mb-3 h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14M6 17v2m12-2v2M4 14l1.4-4.2A2 2 0 0 1 7.3 8.4h9.4a2 2 0 0 1 1.9 1.4L20 14v3H4v-3Zm2.5 0h11M7 17h.01M17 17h.01"/></svg>';
            ['icon-slot-a', 'icon-slot-b', 'icon-slot-c'].forEach(id => {
                const target = document.getElementById(id);
                if (target) { target.outerHTML = icon.replace('<svg', `<svg id="${id}"`); }
            });
        }

        function switchDashboardTab(tab) {
            const panels = {
                slot: document.getElementById('slot-panel'),
                history: document.getElementById('history-panel'),
                info: document.getElementById('info-panel'),
            };
            const buttons = {
                slot: document.getElementById('tab-slot'),
                history: document.getElementById('tab-history'),
                info: document.getElementById('tab-info'),
            };

            Object.entries(panels).forEach(([name, panel]) => panel?.classList.toggle('hidden', name !== tab));
            Object.entries(buttons).forEach(([name, button]) => {
                if (!button) return;
                const active = name === tab;
                button.classList.toggle('bg-slate-950', active);
                button.classList.toggle('text-white', active);
                button.classList.toggle('font-black', active);
                button.classList.toggle('text-slate-500', !active);
                button.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        }
    </script>
</x-app-layout>
