<x-app-layout>
    <x-slot name="header">
        <script src="https://cdn.tailwindcss.com"></script>
        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Administrasi & Pemantauan') }}
        </h2>
    </x-slot>

    <div class="py-5 md:py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 md:space-y-8 dashboard-shell">

            <!-- BANNER STATUS UTAMA -->
            <div class="bg-white rounded-3xl p-5 md:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-5 md:gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-orange-50 text-orange-700 font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                        Panel Kontrol Admin • Expo Ready
                    </span>
                    <h3 class="text-2xl font-black text-slate-900">Monitoring Parkir &amp; Antrean AI</h3>
                    <p class="text-slate-500 text-sm mt-1">Pemantauan real-time 3 slot (HC-SR04 &le; 4.0 cm + 3 LDR + 3 LED) &amp; antrean FIFO kamera OCR.</p>
                </div>

                <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-slate-100 text-slate-600 font-extrabold text-xl shadow-inner">
                    <span>MEMUAT DATA...</span>
                </div>
            </div>

            <!-- NAVIGASI ADMIN -->
            <div class="sticky top-16 z-30 rounded-2xl border border-slate-200 bg-white/95 p-1.5 shadow-sm backdrop-blur sm:p-2" role="tablist" aria-label="Navigasi admin">
                <div class="grid grid-cols-4 gap-1.5 sm:gap-2">
                    <button id="admin-tab-overview" onclick="switchAdminTab('overview')" class="min-h-[44px] rounded-xl bg-slate-950 px-2 py-2.5 text-xs font-black text-white transition sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="true">Ringkasan</button>
                    <button id="admin-tab-slots" onclick="switchAdminTab('slots')" class="min-h-[44px] rounded-xl px-2 py-2.5 text-xs font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Slot &amp; Sensor</button>
                    <button id="admin-tab-queue" onclick="switchAdminTab('queue')" class="min-h-[44px] rounded-xl px-2 py-2.5 text-xs font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Antrean OCR</button>
                    <button id="admin-tab-audit" onclick="switchAdminTab('audit')" class="min-h-[44px] rounded-xl px-2 py-2.5 text-xs font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Log Audit</button>
                </div>
            </div>

            <div id="overview-panel" class="space-y-5" role="tabpanel">
                <!-- STATISTIK RINGKAS (SLOT TERSEDIA VS TERISI) -->
                <div class="grid grid-cols-2 gap-3 md:gap-6">
                    <div class="p-4 md:p-6 bg-emerald-50/80 border border-emerald-200/60 rounded-2xl flex justify-between items-center">
                        <div>
                            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Slot Tersedia</span>
                            <div id="stat-tersedia" class="text-4xl font-black text-emerald-800 mt-1">-</div>
                        </div>
                        <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-sm">✓</div>
                    </div>

                    <div class="p-4 md:p-6 bg-rose-50/80 border border-rose-200/60 rounded-2xl flex justify-between items-center">
                        <div>
                            <span class="text-xs font-bold text-rose-700 uppercase tracking-wider">Slot Terisi</span>
                            <div id="stat-terisi" class="text-4xl font-black text-rose-800 mt-1">-</div>
                        </div>
                        <div class="w-12 h-12 bg-rose-500 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-sm">✕</div>
                    </div>
                </div>

                <!-- NOTIFIKASI RINGKAS STATUS SLOT -->
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    <div class="flex min-w-0 items-center gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-sm font-black text-orange-700">i</span><div id="admin-notifications" class="truncate text-sm font-semibold text-slate-700"><span>Menunggu status sensor...</span></div></div>
                    <span id="admin-notification-count" class="shrink-0 rounded-full bg-slate-100 px-2 py-1 text-xs font-black text-slate-500">0</span>
                </div>

                <!-- KESEHATAN SISTEM SESUAI HARDWARE FINAL -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Status Gerbang</span>
                            <span id="gate-health-dot" class="h-3 w-3 rounded-full bg-slate-300"></span>
                        </div>
                        <div id="gate-health-status" class="mt-3 text-2xl font-black text-slate-800">MEMUAT...</div>
                        <p id="gate-health-detail" class="mt-1 text-xs font-semibold text-slate-500">Menunggu data gerbang</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Telemetri ESP32</span>
                            <span id="esp-health-dot" class="h-3 w-3 rounded-full bg-slate-300"></span>
                        </div>
                        <div id="esp-health-status" class="mt-3 text-2xl font-black text-slate-800">MEMUAT...</div>
                        <p id="esp-health-detail" class="mt-1 text-xs font-semibold text-slate-500">Menunggu sinkronisasi slot</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Antrean OCR</span>
                        <div id="ocr-queue-status" class="mt-3 text-2xl font-black text-slate-800">0 ANTRE</div>
                        <p id="ocr-queue-detail" class="mt-1 text-xs font-semibold text-slate-500">Menunggu kendaraan di gerbang</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">3 Sensor LDR</span>
                        <div id="ldr-health-status" class="mt-3 text-xl font-black text-slate-800">MEMUAT...</div>
                        <p id="ldr-health-detail" class="mt-1 text-xs font-semibold text-slate-500">ADC Pin 34, 35, 32</p>
                    </div>
                    <div id="system-alert-card" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Tombol &amp; Sistem</span>
                        <div id="system-alert" class="mt-3 text-sm font-bold text-slate-700">Memeriksa status...</div>
                        <p id="system-alert-time" class="mt-2 text-xs font-semibold text-slate-400">Pemantauan aktif</p>
                    </div>
                </div>
            </div>

            <div id="slots-panel" class="hidden space-y-5" role="tabpanel">
                <!-- FITUR PENCARIAN PLAT / KODE UNIK -->
                <div class="bg-white rounded-3xl p-4 border border-slate-200 shadow-sm search-panel md:p-6">
                    <label for="search-plat" class="block text-sm font-bold text-slate-700 mb-2">Cari berdasarkan plat nomor atau kode unik</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="search" id="search-plat" placeholder="Contoh: DB 3630 EN atau PK-5C3B56" autocomplete="off" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 uppercase font-bold text-slate-800">
                        <button id="search-button" type="button" onclick="cariPlatNomor()" class="min-h-[48px] px-8 py-3 touch-manipulation bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl transition shadow-sm">
                            Cari kendaraan
                        </button>
                    </div>
                    <div id="hasil-pencarian" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 hidden"></div>
                </div>

                <!-- CARDS TELEMETRI 3 SLOT PARKIR (HC-SR04 + LDR + LED + PLAT + WAKTU PARKIR) -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Detail Telemetri Sensor Per Slot (HC-SR04 + LDR + LED)</h3>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 sm:gap-6">
                        @foreach(['a' => 'SLOT A', 'b' => 'SLOT B', 'c' => 'SLOT C'] as $k => $title)
                        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span id="led-dot-{{ $k }}" class="h-3.5 w-3.5 rounded-full bg-slate-300" title="Indikator LED Fisik"></span>
                                    <span class="text-lg font-black text-slate-900">{{ $title }}</span>
                                </div>
                                <span id="badge-slot-{{ $k }}" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">MENUNGGU</span>
                            </div>
                            <div class="space-y-2.5 rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-slate-500 font-medium">Kode Unik:</span>
                                    <b id="kode-unik-slot-{{ $k }}" class="font-mono text-slate-900 font-bold uppercase">-</b>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 font-medium">Nomor Plat:</span>
                                    <b id="plat-slot-{{ $k }}" class="font-mono text-slate-800 font-bold uppercase">-</b>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2">
                                    <span class="text-slate-500 font-medium">HC-SR04 (&le; 4.0 cm):</span>
                                    <b id="jarak-slot-{{ $k }}" class="font-mono text-slate-800 font-bold">- cm</b>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 font-medium">Sensor LDR (ADC):</span>
                                    <b id="ldr-slot-{{ $k }}" class="font-mono text-slate-800 font-bold">-</b>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 font-medium">LED Indikator:</span>
                                    <b id="led-text-{{ $k }}" class="text-slate-600 font-bold">MATI</b>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2">
                                    <span class="text-slate-500 font-medium">Waktu Masuk:</span>
                                    <b id="waktu-slot-{{ $k }}" class="text-slate-700 font-semibold text-xs">-</b>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 font-medium">Durasi Parkir:</span>
                                    <b id="durasi-slot-{{ $k }}" class="text-orange-700 font-black">-</b>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TAB ANTREAN KAMERA OCR (FIFO) -->
            <div id="queue-panel" class="hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6" role="tabpanel">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-600">Computer Vision Gate System</span>
                        <h3 class="mt-1 text-lg font-black text-slate-900">Antrean Plat Kendaraan (`antrean_plat` FIFO)</h3>
                        <p class="mt-1 text-sm text-slate-500">Kendaraan berstatus <b>menunggu_slot</b> akan otomatis tercatat ke slot pertama yang terdeteksi terisi oleh ESP32.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="queue-total-badge" class="w-fit rounded-full bg-orange-50 px-3.5 py-1.5 text-xs font-black text-orange-700">0 data</span>
                        <button type="button" onclick="manageOcrQueue('clear_waiting')" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-black text-rose-700 transition hover:bg-rose-100">Bersihkan Antrean Menunggu</button>
                    </div>
                </div>
                <div id="ocr-queue-list" class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2">
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Memuat antrean kamera dari Firebase...</p>
                </div>
            </div>

            <!-- TAB AUDIT AKTIVITAS REAL-TIME FIREBASE -->
            <div id="audit-panel" class="hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6" role="tabpanel">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-600">Sinkron Cloud Firebase</span>
                        <h3 class="mt-1 text-lg font-black text-slate-900">Riwayat Kendaraan Masuk &amp; Kontrol Gerbang</h3>
                    </div>
                    <a href="{{ route('admin.control') }}" class="rounded-xl bg-slate-950 px-4 py-2 text-xs font-black text-white transition hover:bg-slate-800">Buka Kontrol Gerbang</a>
                </div>
                <p class="mt-2 text-sm text-slate-500">Gabungan catatan antrean plat kamera AI dan perintah buka/tutup gerbang Admin dari Web &amp; Mobile App.</p>
                <div id="admin-activity-log" class="mt-5 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Memuat catatan aktivitas dari Firebase...</p></div>
            </div>

        </div>
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        let database;
        let lastLiveChangeAt = 0;
        let previousSlotsSignature = null;
        let latestSlotsData = {};
        let latestQueueData = {};
        let latestGateLogs = {};
        let currentFullState = false;

        document.addEventListener('DOMContentLoaded', function () {
            setProfessionalStatusIcons();
            switchAdminTab('overview');
            setInterval(() => {
                refreshSystemHealth();
                refreshAllDurations();
            }, 5000);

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

            database.ref('smartpark').on('value', (snapshot) => {
                const smartpark = snapshot.val() || {};
                const gateStatus = String(smartpark.gate || 'CLOSE').toUpperCase();
                const gateUpdatedAt = Number(smartpark.gate_updated_at || 0);
                latestGateLogs = smartpark.gate_logs || {};

                updateGateHealth(gateStatus, gateUpdatedAt, smartpark.gate_last_source);

                const slots = smartpark.slots || {};
                latestSlotsData = slots;
                const currentSignature = JSON.stringify(slots);
                if (previousSlotsSignature === null) {
                    previousSlotsSignature = currentSignature;
                } else if (currentSignature !== previousSlotsSignature) {
                    previousSlotsSignature = currentSignature;
                    lastLiveChangeAt = Date.now();
                }

                renderSlotsTelemetry(slots);
                refreshSystemHealth();
                renderCombinedAudit();
            });

            database.ref('antrean_plat').on('value', (snapshot) => {
                latestQueueData = snapshot.val() || {};
                renderQueuePanel(latestQueueData);
                renderCombinedAudit();
            });
        });

        function renderSlotsTelemetry(data) {
            let countTerisi = 0;
            const ldrValues = [];

            ['a', 'b', 'c'].forEach((k) => {
                const slot = data[`slot_${k}`] || { status: 'KOSONG', kode_unik: '-', plat: '-' };
                const occupied = String(slot.status || '').toUpperCase() === 'TERISI';
                if (occupied) countTerisi++;

                const badge = document.getElementById(`badge-slot-${k}`);
                const ledDot = document.getElementById(`led-dot-${k}`);
                const ledText = document.getElementById(`led-text-${k}`);
                const jarakVal = slot.jarak !== undefined ? Number(slot.jarak).toFixed(1) : '-';
                const ldrVal = slot.ldr !== undefined ? slot.ldr : '-';
                if (slot.ldr !== undefined) ldrValues.push(`${k.toUpperCase()}:${slot.ldr}`);

                document.getElementById(`kode-unik-slot-${k}`).innerText = slot.kode_unik || '-';
                document.getElementById(`plat-slot-${k}`).innerText = slot.plat || slot.plat_nomor || '-';
                document.getElementById(`jarak-slot-${k}`).innerText = `${jarakVal} cm`;
                document.getElementById(`ldr-slot-${k}`).innerText = `${ldrVal} / 4095`;
                document.getElementById(`waktu-slot-${k}`).innerText = occupied && slot.waktu_parkir ? slot.waktu_parkir : '-';
                document.getElementById(`durasi-slot-${k}`).innerText = occupied ? computeDurationFromWaktu(slot.waktu_parkir) : '-';

                if (occupied) {
                    badge.innerText = 'TERISI';
                    badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                    ledDot.className = 'h-3.5 w-3.5 rounded-full bg-rose-500 shadow shadow-rose-500/50 animate-pulse';
                    ledText.innerText = 'MENYALA (ON)';
                    ledText.className = 'text-rose-600 font-black';
                } else {
                    badge.innerText = 'KOSONG';
                    badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                    ledDot.className = 'h-3.5 w-3.5 rounded-full bg-slate-300';
                    ledText.innerText = 'MATI (OFF)';
                    ledText.className = 'text-slate-500 font-bold';
                }
            });

            const ldrStatusEl = document.getElementById('ldr-health-status');
            const ldrDetailEl = document.getElementById('ldr-health-detail');
            if (ldrStatusEl) ldrStatusEl.innerText = ldrValues.length ? '3 AKTIF' : 'MENUNGGU';
            if (ldrDetailEl) ldrDetailEl.innerText = ldrValues.length ? ldrValues.join(' · ') : 'Menunggu pembacaan ADC';

            const totalSlot = 3;
            const countTersedia = totalSlot - countTerisi;
            currentFullState = countTersedia === 0;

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
        }

        function computeDurationFromWaktu(waktuStr) {
            if (!waktuStr || waktuStr === '-') return 'Baru masuk';
            const parsed = new Date(String(waktuStr).replace(' ', 'T'));
            if (Number.isNaN(parsed.getTime())) return waktuStr;
            const diffMs = Math.max(0, Date.now() - parsed.getTime());
            const totalMinutes = Math.floor(diffMs / 60000);
            if (totalMinutes < 1) return '< 1 menit';
            if (totalMinutes < 60) return `${totalMinutes} menit`;
            const hours = Math.floor(totalMinutes / 60);
            const mins = totalMinutes % 60;
            return hours < 24 ? `${hours}j ${mins}m` : `${Math.floor(hours / 24)}h ${hours % 24}j`;
        }

        function refreshAllDurations() {
            ['a', 'b', 'c'].forEach((k) => {
                const slot = latestSlotsData[`slot_${k}`] || {};
                const occupied = String(slot.status || '').toUpperCase() === 'TERISI';
                const target = document.getElementById(`durasi-slot-${k}`);
                if (target) target.innerText = occupied ? computeDurationFromWaktu(slot.waktu_parkir) : '-';
            });
        }

        function parseQueueEntries(queueObj) {
            return Object.entries(queueObj || {})
                .filter(([, val]) => val && typeof val === 'object')
                .map(([key, val]) => {
                    const num = parseInt(String(key).split('_')[1] || '0', 10) || 0;
                    return { key, num, ...val };
                })
                .sort((a, b) => b.num - a.num);
        }

        function renderQueuePanel(queueObj) {
            const entries = parseQueueEntries(queueObj);
            const waiting = entries.filter(item => ['menunggu_slot', 'menunggu'].includes(String(item.status || '').toLowerCase()));

            const statusEl = document.getElementById('ocr-queue-status');
            const detailEl = document.getElementById('ocr-queue-detail');
            const badgeEl = document.getElementById('queue-total-badge');
            const listEl = document.getElementById('ocr-queue-list');

            if (statusEl) {
                statusEl.innerText = waiting.length > 0 ? `${waiting.length} MENUNGGU` : '0 ANTRE';
                statusEl.className = `mt-3 text-2xl font-black ${waiting.length > 0 ? 'text-orange-600' : 'text-slate-800'}`;
            }
            if (detailEl) {
                detailEl.innerText = waiting.length > 0
                    ? `Terdepan: ${waiting[waiting.length - 1].plat || '-'} (${waiting[waiting.length - 1].kode_unik || '-'})`
                    : `${entries.length} total histori OCR tercatat`;
            }
            if (badgeEl) badgeEl.innerText = `${waiting.length} menunggu · ${entries.length} total`;
            if (!listEl) return;

            if (!entries.length) {
                listEl.innerHTML = '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada data antrean plat dari kamera OCR.</p>';
                return;
            }

            listEl.innerHTML = entries.slice(0, 12).map(item => {
                const isWaiting = ['menunggu_slot', 'menunggu'].includes(String(item.status || '').toLowerCase());
                const slotLabel = item.slot && item.slot !== '-' ? String(item.slot).replace('slot_', 'SLOT ').toUpperCase() : 'Menunggu masuk slot';
                return `<div class="flex items-center justify-between rounded-2xl border ${isWaiting ? 'border-orange-300 bg-orange-50/70' : 'border-slate-200 bg-slate-50'} p-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-base font-black text-slate-900">${item.plat || '-'}</span>
                            <span class="rounded-md bg-white px-2 py-0.5 font-mono text-xs font-bold text-orange-700 border border-orange-200">${item.kode_unik || '-'}</span>
                        </div>
                        <p class="mt-1 text-xs font-semibold text-slate-500">#${item.num} · Gerbang: ${item.waktu_gerbang || '-'}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block rounded-full px-3 py-1 text-xs font-black ${isWaiting ? 'bg-orange-500 text-white animate-pulse' : 'bg-emerald-100 text-emerald-700'}">${isWaiting ? 'ANTRE FIFO' : slotLabel}</span>
                        ${isWaiting ? `<button type="button" onclick="manageOcrQueue('skip', '${item.key}')" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-600 transition hover:border-rose-300 hover:text-rose-600">Lewati</button>` : ''}
                    </div>
                </div>`;
            }).join('');
        }

        function renderCombinedAudit() {
            const target = document.getElementById('admin-activity-log');
            if (!target) return;

            const queueItems = parseQueueEntries(latestQueueData).slice(0, 8).map(item => ({
                title: `Kamera OCR: ${item.plat || '-'} (${item.kode_unik || '-'})`,
                subtitle: item.status === 'terpakai'
                    ? `Masuk ke ${String(item.slot || '').replace('slot_', 'Slot ').toUpperCase()}`
                    : 'Menunggu kendaraan masuk ke slot parkir',
                time: item.waktu_gerbang || '-',
                badge: item.status === 'terpakai' ? 'TERPAKAI' : 'MENUNGGU',
                tone: item.status === 'terpakai' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700',
            }));

            const gateItems = Object.values(latestGateLogs || {})
                .filter(item => item && typeof item === 'object')
                .sort((a, b) => Number(b.timestamp_ms || 0) - Number(a.timestamp_ms || 0))
                .slice(0, 6)
                .map(item => ({
                    title: `Perintah Gerbang: ${item.status}${item.override ? ' (Override)' : ''}`,
                    subtitle: `Oleh ${item.actor || 'Admin'} via ${item.source || 'Admin'}`,
                    time: item.time || '-',
                    badge: item.source || 'ADMIN',
                    tone: 'bg-slate-200 text-slate-800',
                }));

            const combined = [...gateItems, ...queueItems].slice(0, 12);

            if (!combined.length) {
                target.innerHTML = '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada aktivitas tercatat di Firebase.</p>';
                return;
            }

            target.innerHTML = combined.map(item => `
                <div class="flex flex-col gap-2 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-black text-slate-900">${item.title}</p>
                        <p class="text-xs font-semibold text-slate-500">${item.subtitle}</p>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="rounded-full px-2.5 py-1 text-[10px] font-black uppercase ${item.tone}">${item.badge}</span>
                        <span class="text-xs font-bold text-slate-400">${item.time}</span>
                    </div>
                </div>`).join('');
        }

        function updateGateHealth(status, updatedAtMs, lastSource) {
            const statusEl = document.getElementById('gate-health-status');
            const detailEl = document.getElementById('gate-health-detail');
            const dotEl = document.getElementById('gate-health-dot');
            if (!statusEl || !detailEl || !dotEl) return;

            const isOpening = status === 'OPEN' || (updatedAtMs > 0 && Date.now() - updatedAtMs < 4500);
            statusEl.innerText = isOpening ? 'TERBUKA' : 'TERTUTUP';
            statusEl.className = `mt-3 text-2xl font-black ${isOpening ? 'text-emerald-600' : 'text-slate-800'}`;
            dotEl.className = `h-3 w-3 rounded-full ${isOpening ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'}`;
            detailEl.innerText = isOpening
                ? 'Membuka 4 detik (otomatis tutup)'
                : (lastSource ? `Terakhir: ${lastSource}` : 'Servo standby tertutup (90°)');
        }

        function refreshSystemHealth() {
            const espStatusEl = document.getElementById('esp-health-status');
            const espDetailEl = document.getElementById('esp-health-detail');
            const espDotEl = document.getElementById('esp-health-dot');
            const isLiveActive = lastLiveChangeAt > 0 && (Date.now() - lastLiveChangeAt) <= 20000;

            if (espStatusEl && espDetailEl && espDotEl) {
                if (isLiveActive) {
                    espStatusEl.innerText = 'ONLINE';
                    espStatusEl.className = 'mt-3 text-2xl font-black text-emerald-600';
                    espDotEl.className = 'h-3 w-3 rounded-full bg-emerald-500 animate-pulse';
                    espDetailEl.innerText = `Update sensor ${formatElapsed(Date.now() - lastLiveChangeAt)} lalu`;
                } else if (lastLiveChangeAt > 0) {
                    espStatusEl.innerText = 'OFFLINE';
                    espStatusEl.className = 'mt-3 text-2xl font-black text-rose-600';
                    espDotEl.className = 'h-3 w-3 rounded-full bg-rose-500';
                    espDetailEl.innerText = `Terakhir aktif ${formatElapsed(Date.now() - lastLiveChangeAt)} lalu`;
                } else {
                    espStatusEl.innerText = 'OFFLINE';
                    espStatusEl.className = 'mt-3 text-2xl font-black text-rose-600';
                    espDotEl.className = 'h-3 w-3 rounded-full bg-rose-500';
                    espDetailEl.innerText = 'Belum ada update sensor baru dari ESP32';
                }
            }

            const alerts = [];
            if (!isLiveActive) {
                alerts.push('ESP32 belum mengirim pembaruan sensor baru.');
            }
            if (currentFullState) {
                alerts.push('Parkir penuh (3/3). Push-button fisik dikunci otomatis.');
            }
            updateSystemAlert(alerts);
        }

        function formatElapsed(milliseconds) {
            const seconds = Math.max(0, Math.floor(milliseconds / 1000));
            if (seconds < 5) return 'baru saja';
            if (seconds < 60) return `${seconds} dtk`;
            const minutes = Math.floor(seconds / 60);
            return minutes < 60 ? `${minutes} mnt` : `${Math.floor(minutes / 60)}j ${minutes % 60}m`;
        }

        function updateSystemAlert(alerts) {
            const card = document.getElementById('system-alert-card');
            const alertEl = document.getElementById('system-alert');
            const timeEl = document.getElementById('system-alert-time');
            if (!card || !alertEl || !timeEl) return;

            const hasAlert = alerts.length > 0;
            card.className = `rounded-2xl border p-5 shadow-sm ${hasAlert ? 'border-amber-200 bg-amber-50' : 'border-emerald-200 bg-emerald-50'}`;
            alertEl.className = `mt-3 text-sm font-bold ${hasAlert ? 'text-amber-900' : 'text-emerald-800'}`;
            alertEl.innerText = hasAlert ? alerts.join(' ') : 'Push-button gerbang & sensor siap.';
            timeEl.innerText = hasAlert ? 'Gunakan Override Admin bila perlu' : 'Semua sistem beroperasi normal';
        }

        function setProfessionalStatusIcons() {
            const icons = document.querySelectorAll('.dashboard-shell .w-12.h-12');
            const check = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>';
            const cross = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" d="m7 7 10 10M17 7 7 17"/></svg>';
            if (icons[0]) icons[0].innerHTML = check;
            if (icons[1]) icons[1].innerHTML = cross;
        }

        function updateAdminNotifications(available) {
            const target = document.getElementById('admin-notifications');
            const count = document.getElementById('admin-notification-count');
            const notifications = [];
            if (available === 0) notifications.push({ text: 'Semua slot terisi (3/3) — Tombol fisik gerbang terkunci otomatis oleh ESP32.', toneClass: 'border-rose-500 bg-rose-50', textClass: 'text-rose-800' });
            if (available === 1) notifications.push({ text: 'Sisa 1 slot parkir tersedia.', toneClass: 'border-amber-500 bg-amber-50', textClass: 'text-amber-800' });
            if (!notifications.length) notifications.push({ text: `${available} slot tersedia untuk digunakan.`, toneClass: 'border-emerald-500 bg-emerald-50', textClass: 'text-emerald-800' });
            if (target) target.innerHTML = notifications.map(item => `<div class="rounded-xl border-l-4 ${item.toneClass} px-4 py-2 text-sm font-semibold ${item.textClass}">${item.text}</div>`).join('');
            if (count) count.innerText = notifications.length;
        }

        function switchAdminTab(tab) {
            const panels = {
                overview: document.getElementById('overview-panel'),
                slots: document.getElementById('slots-panel'),
                queue: document.getElementById('queue-panel'),
                audit: document.getElementById('audit-panel'),
            };
            const buttons = {
                overview: document.getElementById('admin-tab-overview'),
                slots: document.getElementById('admin-tab-slots'),
                queue: document.getElementById('admin-tab-queue'),
                audit: document.getElementById('admin-tab-audit'),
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

        async function cariPlatNomor() {
            const inputPlat = document.getElementById('search-plat').value.trim().toUpperCase();
            const hasilEl = document.getElementById('hasil-pencarian');
            const searchButton = document.getElementById('search-button');
            hasilEl.classList.remove('hidden');

            if (!inputPlat) {
                hasilEl.innerHTML = '<span class="text-rose-600">Harap masukkan plat nomor atau kode unik yang dicari.</span>';
                return;
            }

            const normalize = value => String(value || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const findSlot = (slots, query) => Object.entries(slots || {}).find(([, slotData]) => {
                if (String(slotData?.status || '').toUpperCase() !== 'TERISI') return false;
                const values = [slotData.kode_unik, slotData.plat, slotData.plat_nomor, slotData.nomor_plat, slotData.plate];
                return values.some(value => value && value !== '-' && normalize(value) === normalize(query));
            });

            searchButton.disabled = true;
            searchButton.classList.add('opacity-70', 'cursor-wait');
            try {
                let match = findSlot(latestSlotsData, inputPlat);
                let kodeUnik = inputPlat;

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

                    if (response.ok) {
                        ({ kode_unik: kodeUnik } = await response.json());
                        match = findSlot(latestSlotsData, kodeUnik);
                    }
                }

                if (match) {
                    const namaSlot = match[0].replace('slot_', 'Slot ').toUpperCase();
                    const s = match[1];
                    hasilEl.innerHTML = `<span class="text-emerald-700">Kendaraan aktif ditemukan di <b class="text-orange-600 font-black">${namaSlot}</b>.</span> <span class="text-slate-600">Plat: <b class="font-mono text-slate-900">${s.plat || '-'}</b> · Kode: <b class="font-mono text-slate-900">${s.kode_unik || kodeUnik}</b>${s.waktu_parkir ? ` · Masuk: <b class="text-slate-900">${s.waktu_parkir}</b> (${computeDurationFromWaktu(s.waktu_parkir)})` : ''}</span>`;
                    return;
                }

                const queueMatch = parseQueueEntries(latestQueueData).find(item =>
                    normalize(item.plat) === normalize(inputPlat) || normalize(item.kode_unik) === normalize(kodeUnik)
                );

                if (queueMatch) {
                    const waiting = ['menunggu_slot', 'menunggu'].includes(String(queueMatch.status || '').toLowerCase());
                    hasilEl.innerHTML = waiting
                        ? `<span class="text-amber-700">Kendaraan <b class="font-mono">${queueMatch.plat}</b> (${queueMatch.kode_unik}) sedang berada di <b>Antrean Gerbang (#${queueMatch.num})</b> sejak ${queueMatch.waktu_gerbang}, menunggu masuk ke slot.</span>`
                        : `<span class="text-slate-700">Kendaraan <b class="font-mono">${queueMatch.plat}</b> (${queueMatch.kode_unik}) tercatat di riwayat antrean #${queueMatch.num} (${queueMatch.waktu_gerbang}, ${queueMatch.slot || '-'}), namun saat ini sudah keluar dari slot.</span>`;
                    return;
                }

                hasilEl.innerHTML = `Kendaraan dengan pencarian <b class="text-slate-900">${inputPlat}</b> <span class="text-rose-600">tidak ditemukan di slot aktif maupun antrean OCR.</span>`;
            } catch (error) {
                hasilEl.innerHTML = '<span class="text-rose-600">Pencarian gagal dijalankan.</span>';
            } finally {
                searchButton.disabled = false;
                searchButton.classList.remove('opacity-70', 'cursor-wait');
            }
        }

        async function manageOcrQueue(action, queueKey = null) {
            try {
                const response = await fetch('{{ route('admin.ocr-queue') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ action, queue_key: queueKey }),
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Gagal memperbarui antrean.');
            } catch (error) {
                window.alert(error.message || 'Gagal memperbarui antrean OCR.');
            }
        }
    </script>
</x-app-layout>
