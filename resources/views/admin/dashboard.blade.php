<x-app-layout>
    <x-slot name="header">
        <!-- CDN Tailwind CSS biar style visual langsung aktif sempurna -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Administrasi & Pemantauan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 dashboard-shell">

            <!-- BANNER STATUS UTAMA -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-orange-50 text-orange-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Panel Kontrol Admin
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Monitoring Parkir Kampus</h3>
                    <p class="text-slate-500 text-sm mt-1">Pemantauan status 3 slot dan identitas kendaraan secara real-time.</p>
                </div>
                
                <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-slate-100 text-slate-600 font-extrabold text-xl shadow-inner">
                    <span>MEMUAT DATA...</span>
                </div>
            </div>

            <!-- NAVIGASI ADMIN -->
            <div class="sticky top-16 z-30 rounded-2xl border border-slate-200 bg-white/95 p-2 shadow-sm backdrop-blur" role="tablist" aria-label="Navigasi admin">
                <div class="grid grid-cols-2 gap-2">
                    <button id="admin-tab-monitoring" onclick="switchAdminTab('monitoring')" class="rounded-xl bg-slate-950 px-4 py-3 text-sm font-black text-white transition" role="tab" aria-selected="true">Monitoring</button>
                    <button id="admin-tab-audit" onclick="switchAdminTab('audit')" class="rounded-xl px-4 py-3 text-sm font-bold text-slate-500 transition hover:bg-slate-100" role="tab" aria-selected="false">Audit Aktivitas</button>
                </div>
            </div>

            <div id="monitoring-panel" class="space-y-5" role="tabpanel">
            <!-- STATISTIK RINGKAS (SLOT TERSEDIA VS TERISI) -->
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

            <!-- NOTIFIKASI RINGKAS STATUS SLOT -->
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <div class="flex min-w-0 items-center gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-sm font-black text-orange-700">i</span><div id="admin-notifications" class="truncate text-sm font-semibold text-slate-700"><span>Menunggu status sensor...</span></div></div>
                <span id="admin-notification-count" class="shrink-0 rounded-full bg-slate-100 px-2 py-1 text-xs font-black text-slate-500">0</span>
            </div>

            <!-- FITUR PENCARIAN PLAT / KODE UNIK -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm search-panel">
                <label for="search-plat" class="block text-sm font-bold text-slate-700 mb-2">Cari berdasarkan plat nomor atau kode unik</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="search" id="search-plat" placeholder="Contoh: DD 1234 AB atau PK-A1B2C3" autocomplete="off" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 uppercase font-bold text-slate-800">
                    <button id="search-button" type="button" onclick="cariPlatNomor()" class="min-h-[48px] px-8 py-3 touch-manipulation bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl transition shadow-sm">
                        Cari kendaraan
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
                                <span class="text-slate-500 font-medium">Kode Unik:</span>
                                <b id="kode-unik-slot-a" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Nomor Plat:</span>
                                <b id="plat-slot-a" class="font-mono text-slate-700 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between border-t border-slate-200 pt-2">
                                <span class="text-slate-500 font-medium">Durasi:</span>
                                <b id="durasi-slot-a" class="text-orange-700 font-bold">-</b>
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
                                <span class="text-slate-500 font-medium">Kode Unik:</span>
                                <b id="kode-unik-slot-b" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Nomor Plat:</span>
                                <b id="plat-slot-b" class="font-mono text-slate-700 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between border-t border-slate-200 pt-2">
                                <span class="text-slate-500 font-medium">Durasi:</span>
                                <b id="durasi-slot-b" class="text-orange-700 font-bold">-</b>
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
                                <span class="text-slate-500 font-medium">Kode Unik:</span>
                                <b id="kode-unik-slot-c" class="text-slate-900 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500 font-medium">Nomor Plat:</span>
                                <b id="plat-slot-c" class="font-mono text-slate-700 font-bold uppercase">-</b>
                            </div>
                            <div class="flex justify-between border-t border-slate-200 pt-2">
                                <span class="text-slate-500 font-medium">Durasi:</span>
                                <b id="durasi-slot-c" class="text-orange-700 font-bold">-</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <!-- TAB AUDIT AKTIVITAS -->
            <div id="audit-panel" class="hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6" role="tabpanel">
                <div class="flex items-center justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-orange-600">Audit lokal</span><h3 class="mt-1 text-lg font-black text-slate-900">Aktivitas admin</h3></div><button type="button" onclick="clearAdminActivity()" class="min-h-[44px] px-3 text-xs font-bold text-slate-400 transition hover:text-rose-600">Bersihkan</button></div>
                <p class="mt-2 text-sm text-slate-500">Catatan perubahan status slot dan pencarian kendaraan pada perangkat ini.</p>
                <div id="admin-activity-log" class="mt-5 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada aktivitas.</p></div>
            </div>

        </div>
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        let database;

        document.addEventListener('DOMContentLoaded', function () {
            setProfessionalStatusIcons();
            renderAdminActivity();
            switchAdminTab('monitoring');
            setInterval(refreshSlotDurations, 60000);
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

            document.getElementById('search-plat').addEventListener('keydown', (event) => {
                if (event.key === 'Enter') cariPlatNomor();
            });

            // SINKRONISASI REAL-TIME DENGAN FIREBASE (3 SLOT)
            database.ref('smartpark/slots').on('value', (snapshot) => {
                const data = snapshot.val();
                if (!data) return;

                let countTerisi = 0;

                // --- SLOT A ---
                const slotA = data.slot_a || { status: 'KOSONG', kode_unik: '-', plat_nomor: '-' };
                updateSlotDuration('a', slotA);
                trackSlotStatus('A', slotA.status);
                const badgeA = document.getElementById('badge-slot-a');
                document.getElementById('kode-unik-slot-a').innerText = slotA.kode_unik || '-';
                document.getElementById('plat-slot-a').innerText = slotA.plat_nomor || slotA.nomor_plat || slotA.plate || '-';
                if (slotA.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeA.innerText = 'TERISI';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeA.innerText = 'KOSONG';
                    badgeA.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }

                // --- SLOT B ---
                const slotB = data.slot_b || { status: 'KOSONG', kode_unik: '-', plat_nomor: '-' };
                updateSlotDuration('b', slotB);
                trackSlotStatus('B', slotB.status);
                const badgeB = document.getElementById('badge-slot-b');
                document.getElementById('kode-unik-slot-b').innerText = slotB.kode_unik || '-';
                document.getElementById('plat-slot-b').innerText = slotB.plat_nomor || slotB.nomor_plat || slotB.plate || '-';
                if (slotB.status.toUpperCase() === 'TERISI') {
                    countTerisi++;
                    badgeB.innerText = 'TERISI';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                } else {
                    badgeB.innerText = 'KOSONG';
                    badgeB.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }

                // --- SLOT C ---
                const slotC = data.slot_c || { status: 'KOSONG', kode_unik: '-', plat_nomor: '-' };
                updateSlotDuration('c', slotC);
                trackSlotStatus('C', slotC.status);
                const badgeC = document.getElementById('badge-slot-c');
                document.getElementById('kode-unik-slot-c').innerText = slotC.kode_unik || '-';
                document.getElementById('plat-slot-c').innerText = slotC.plat_nomor || slotC.nomor_plat || slotC.plate || '-';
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

                updateAdminNotifications(countTersedia);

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

        function setProfessionalStatusIcons() {
            const icons = document.querySelectorAll('.dashboard-shell .w-12.h-12');
            const check = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>';
            const cross = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" d="m7 7 10 10M17 7 7 17"/></svg>';
            if (icons[0]) icons[0].innerHTML = check;
            if (icons[1]) icons[1].innerHTML = cross;
        }

        function updateSlotDuration(slot, slotData) {
            const target = document.getElementById(`durasi-slot-${slot}`);
            if (!target) return;
            const key = `smartpark_admin_slot_${slot}_started`;
            const occupied = String(slotData.status || '').toUpperCase() === 'TERISI';
            if (!occupied) {
                localStorage.removeItem(key);
                target.innerText = '-';
                return;
            }
            if (!localStorage.getItem(key)) localStorage.setItem(key, Date.now());
            const elapsed = Math.max(0, Date.now() - Number(localStorage.getItem(key)));
            const minutes = Math.floor(elapsed / 60000);
            target.innerText = minutes < 60 ? `${minutes} menit` : `${Math.floor(minutes / 60)}j ${minutes % 60}m`;
        }

        function refreshSlotDurations() {
            ['a', 'b', 'c'].forEach(slot => {
                const started = Number(localStorage.getItem(`smartpark_admin_slot_${slot}_started`));
                const target = document.getElementById(`durasi-slot-${slot}`);
                if (!started || !target) return;
                const minutes = Math.floor(Math.max(0, Date.now() - started) / 60000);
                target.innerText = minutes < 60 ? `${minutes} menit` : `${Math.floor(minutes / 60)}j ${minutes % 60}m`;
            });
        }

        function trackSlotStatus(slot, status) {
            const current = String(status || '').toUpperCase();
            const key = `smartpark_admin_slot_status_${slot}`;
            const previous = localStorage.getItem(key);
            if (previous && previous !== current) {
                addAdminActivity(`Slot ${slot} berubah menjadi ${current.toLowerCase()}.`);
            }
            localStorage.setItem(key, current);
        }

        function updateAdminNotifications(available) {
            const target = document.getElementById('admin-notifications');
            const count = document.getElementById('admin-notification-count');
            const notifications = [];
            if (available === 0) notifications.push({ text: 'Semua slot sedang terisi.', toneClass: 'border-rose-500 bg-rose-50', textClass: 'text-rose-800' });
            if (available === 1) notifications.push({ text: 'Sisa satu slot tersedia.', toneClass: 'border-amber-500 bg-amber-50', textClass: 'text-amber-800' });
            if (!notifications.length) notifications.push({ text: `${available} slot tersedia untuk digunakan.`, toneClass: 'border-emerald-500 bg-emerald-50', textClass: 'text-emerald-800' });
            if (target) target.innerHTML = notifications.map(item => `<div class="rounded-xl border-l-4 ${item.toneClass} px-4 py-3 text-sm font-semibold ${item.textClass}">${item.text}</div>`).join('');
            if (count) count.innerText = notifications.length;
        }

        function addAdminActivity(message) {
            const activities = JSON.parse(localStorage.getItem('smartpark_admin_activity') || '[]');
            const entry = { message, time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) };
            if (activities[0]?.message === message && activities[0]?.time === entry.time) return;
            activities.unshift(entry);
            localStorage.setItem('smartpark_admin_activity', JSON.stringify(activities.slice(0, 8)));
            renderAdminActivity();
        }

        function renderAdminActivity() {
            const target = document.getElementById('admin-activity-log');
            if (!target) return;
            const activities = JSON.parse(localStorage.getItem('smartpark_admin_activity') || '[]');
            target.innerHTML = activities.length ? activities.map(item => `<div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3"><span class="text-sm font-semibold text-slate-700">${item.message}</span><span class="text-xs font-bold text-slate-400">${item.time}</span></div>`).join('') : '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada aktivitas.</p>';
        }

        function clearAdminActivity() {
            localStorage.removeItem('smartpark_admin_activity');
            renderAdminActivity();
        }

        function formatDetectedTime(slotData) {
            const value = slotData.updated_at || slotData.timestamp || slotData.last_seen;
            if (!value) return '';
            const date = new Date(value);
            return Number.isNaN(date.getTime()) ? String(value) : date.toLocaleString('id-ID');
        }

        function switchAdminTab(tab) {
            const monitoring = document.getElementById('monitoring-panel');
            const audit = document.getElementById('audit-panel');
            const monitoringButton = document.getElementById('admin-tab-monitoring');
            const auditButton = document.getElementById('admin-tab-audit');
            const isMonitoring = tab === 'monitoring';

            monitoring?.classList.toggle('hidden', !isMonitoring);
            audit?.classList.toggle('hidden', isMonitoring);
            [monitoringButton, auditButton].forEach((button, index) => {
                if (!button) return;
                const active = index === (isMonitoring ? 0 : 1);
                button.classList.toggle('bg-slate-950', active);
                button.classList.toggle('text-white', active);
                button.classList.toggle('font-black', active);
                button.classList.toggle('text-slate-500', !active);
                button.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        }

        // Pencarian mendukung plat nomor dan kode unik tanpa membedakan spasi/tanda baca.
        async function cariPlatNomor() {
            const inputPlat = document.getElementById('search-plat').value.trim().toUpperCase();
            const hasilEl = document.getElementById('hasil-pencarian');
            const searchButton = document.getElementById('search-button');
            hasilEl.classList.remove('hidden');

            if (!inputPlat) {
                hasilEl.innerHTML = '<span class="text-rose-600">Harap masukkan plat nomor yang dicari.</span>';
                return;
            }

            const normalize = value => String(value || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const findSlot = (slots, query) => Object.entries(slots || {}).find(([slotKey, slotData]) => {
                const values = [slotData.kode_unik, slotData.plat_nomor, slotData.nomor_plat, slotData.plate];
                return values.some(value => normalize(value) === normalize(query));
            });

            searchButton.disabled = true;
            searchButton.classList.add('opacity-70', 'cursor-wait');
            try {
                const snapshot = await database.ref('smartpark/slots').once('value');
                const slots = snapshot.val() || {};
                let match = findSlot(slots, inputPlat);
                let kodeUnik = inputPlat;

                // Jika input adalah plat yang belum menyimpan plat di Firebase, cari kode turunannya.
                if (!match && !normalize(inputPlat).startsWith('PK')) {
                    const response = await fetch('{{ route('admin.parking-code') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ plat_nomor: inputPlat }),
                    });

                    if (!response.ok) throw new Error('Kode pencarian tidak dapat dibuat.');
                    ({ kode_unik: kodeUnik } = await response.json());
                    match = findSlot(slots, kodeUnik);
                }

                const namaSlot = match ? match[0].replace('slot_', 'Slot ').toUpperCase() : null;
                const waktuDeteksi = match ? formatDetectedTime(match[1]) : null;
                addAdminActivity(`Pencarian kendaraan: ${inputPlat}`);

                hasilEl.innerHTML = namaSlot
                    ? `<span class="text-emerald-700">Kendaraan ditemukan di <b class="text-orange-600 font-black">${namaSlot}</b>.</span> <span class="text-slate-500">Kode: <b class="text-slate-900">${match[1].kode_unik || kodeUnik}</b>${waktuDeteksi ? ` · Terdeteksi: <b class="text-slate-900">${waktuDeteksi}</b>` : ''}</span>`
                    : `Kendaraan dengan pencarian <b class="text-slate-900">${inputPlat}</b> <span class="text-rose-600">tidak ditemukan di area parkir.</span>`;
            } catch (error) {
                hasilEl.innerHTML = '<span class="text-rose-600">Pencarian gagal. Periksa konfigurasi kunci OCR.</span>';
            } finally {
                searchButton.disabled = false;
                searchButton.classList.remove('opacity-70', 'cursor-wait');
            }
        }
    </script>
</x-app-layout>
