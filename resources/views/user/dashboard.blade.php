@php
    /** @var \App\Models\User $currentUser */
    $currentUser = auth()->user();
    $userPayload = $currentUser->toMobilePayload();
@endphp
<x-app-layout>
    <x-slot name="header">
        <script src="https://cdn.tailwindcss.com"></script>
        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Mahasiswa & Dosen') }}
        </h2>
    </x-slot>

    <div class="py-5 md:py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 md:space-y-8 dashboard-shell">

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

            <!-- DETEKSI OTOMATIS KENDARAAN TERDAFTAR -->
            <div id="auto-vehicle-banner" class="hidden rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full bg-emerald-600 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-white">Deteksi Otomatis Kamera AI</span>
                        <h4 id="auto-vehicle-title" class="mt-2 text-lg font-black text-emerald-950">Kendaraanmu terdeteksi di area parkir</h4>
                        <p id="auto-vehicle-detail" class="mt-0.5 text-sm font-medium text-emerald-800"></p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="w-fit rounded-xl border border-emerald-300 bg-white px-4 py-2 text-xs font-black text-emerald-800 transition hover:bg-emerald-100">Kelola Plat Kendaraan</a>
                </div>
            </div>

            <!-- WIDGET PENANDA PARKIR PRIBADI (TERSINKRON KE MYSQL & MOBILE APP) -->
            <div class="bg-slate-950 rounded-3xl p-5 md:p-6 text-white shadow-md border border-slate-800">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <span class="text-orange-300 font-bold text-xs uppercase tracking-wider">Sinkron Web &amp; Aplikasi Mobile</span>
                        <h4 class="text-xl font-extrabold mt-0.5">Simpan lokasi parkir dalam satu klik</h4>
                        <p id="user-park-status" class="text-slate-300 text-sm mt-1">Pilih slot tempat kendaraanmu diparkir.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900 px-4 py-2.5 text-xs">
                        <span class="block text-slate-400 font-bold uppercase tracking-wider text-[10px]">Identitas Kendaraan Akun</span>
                        @if($userPayload['vehicle_plate'])
                            <span class="mt-0.5 block font-mono text-sm font-black text-orange-300">{{ $userPayload['vehicle_plate'] }} <span class="text-slate-400">•</span> {{ $userPayload['parking_code'] }}</span>
                        @else
                            <a href="{{ route('profile.edit') }}" class="mt-0.5 inline-block font-bold text-orange-400 underline hover:text-orange-300">+ Tambah nomor plat di Profil</a>
                        @endif
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <button id="save-slot-a" onclick="saveUserSlot('SLOT A')" class="slot-save-button min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700" aria-pressed="false"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot A</span></button>
                    <button id="save-slot-b" onclick="saveUserSlot('SLOT B')" class="slot-save-button min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700" aria-pressed="false"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot B</span></button>
                    <button id="save-slot-c" onclick="saveUserSlot('SLOT C')" class="slot-save-button min-h-[60px] touch-manipulation rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-left transition hover:border-orange-400 hover:bg-slate-700" aria-pressed="false"><span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih lokasi</span><span class="mt-1 block text-base font-black text-white">Slot C</span></button>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button id="btn-clear-slot" onclick="clearUserSlot()" class="hidden rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-700">Selesai parkir</button>
                    <span class="text-xs text-slate-400">Tersimpan di akun MySQL (otomatis tampil di Web &amp; Mobile App selama maksimal 8 jam).</span>
                </div>
            </div>

            <!-- NAVIGASI DASHBOARD -->
            <div class="sticky top-16 z-30 rounded-2xl border border-slate-200 bg-white/95 p-1.5 shadow-sm backdrop-blur sm:p-2" role="tablist" aria-label="Navigasi dashboard">
                <div class="grid grid-cols-4 gap-1.5 sm:gap-2">
                    <button id="tab-overview" onclick="switchDashboardTab('overview')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl bg-slate-950 px-1 py-2.5 text-[10px] font-black text-white transition sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="true">Ringkasan</button>
                    <button id="tab-slot" onclick="switchDashboardTab('slot')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl px-1 py-2.5 text-[10px] font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Slot</button>
                    <button id="tab-history" onclick="switchDashboardTab('history')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl px-1 py-2.5 text-[10px] font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Riwayat</button>
                    <button id="tab-info" onclick="switchDashboardTab('info')" class="dashboard-tab min-h-[44px] touch-manipulation rounded-xl px-1 py-2.5 text-[10px] font-bold text-slate-500 transition hover:bg-slate-100 sm:px-4 sm:py-3 sm:text-sm" role="tab" aria-selected="false">Informasi</button>
                </div>
            </div>

            <!-- RIWAYAT DAN NOTIFIKASI PERSONAL -->
            <div id="history-panel" class="hidden grid grid-cols-1 gap-4 lg:grid-cols-2" role="tabpanel">
                <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6"><div class="flex items-center justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-orange-600">Aktivitas akun</span><h4 class="mt-1 text-lg font-black text-slate-900">Riwayat parkir</h4></div><span class="rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">Sinkron MySQL</span></div><div id="parking-history" class="mt-4 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada riwayat parkir.</p></div></div>
                <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6"><div class="flex items-center justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Informasi sistem</span><h4 class="mt-1 text-lg font-black text-slate-900">Notifikasi live</h4></div><span id="notification-count" class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-black text-emerald-700">0 baru</span></div><div id="parking-notifications" class="mt-4 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Notifikasi akan muncul saat ada aktivitas parkir.</p></div></div>
            </div>

            <div id="info-panel" class="hidden rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6" role="tabpanel">
                <div class="flex items-start gap-4"><div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-black text-emerald-700">i</div><div><span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Informasi sistem</span><h4 class="mt-1 text-lg font-black text-slate-900">Cara kerja SmartPark ITH</h4><p class="mt-2 text-sm leading-6 text-slate-500">Saat tiba di gerbang, tekan tombol fisik agar palang membuka otomatis (selama slot belum penuh) dan kamera AI akan membaca plat kendaraanmu ke dalam antrean FIFO. Isi nomor plat di menu Profil agar posisimu otomatis dikenali baik di Website maupun Aplikasi Mobile SPARK ITH.</p></div></div>
                <div class="mt-6 grid gap-3 md:grid-cols-3"><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">01</p><p class="mt-1 text-sm font-bold text-slate-800">Masuk gerbang &amp; scan plat AI</p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">02</p><p class="mt-1 text-sm font-bold text-slate-800">Parkir di slot kosong (LED menyala)</p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-bold uppercase text-slate-400">03</p><p class="mt-1 text-sm font-bold text-slate-800">Pantau dari Web atau Mobile App</p></div></div>
            </div>

            <!-- STATISTIK RINGKAS -->
            <div id="overview-panel" class="space-y-5 md:space-y-8" role="tabpanel">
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
            </div>

            <div id="slot-panel" class="hidden space-y-5 md:space-y-8" role="tabpanel">
                <!-- DENAH VISUAL 3 SLOT PARKIR -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Pemantauan Detail Slot</h3>
                    <div class="grid grid-cols-3 gap-2 sm:gap-6">
                        @foreach(['a' => 'SLOT A', 'b' => 'SLOT B', 'c' => 'SLOT C'] as $key => $label)
                        <div id="card-slot-{{ $key }}" class="slot-card min-w-0 rounded-xl border border-slate-200 bg-white p-2 shadow-sm transition-colors duration-300 sm:rounded-2xl sm:p-4 md:p-6">
                            <div>
                                <div class="mb-3 flex flex-col items-start gap-2 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
                                    <span id="slot-label-{{ $key }}" class="text-sm font-black text-slate-800 sm:text-xl">{{ $label }}</span>
                                    <span id="badge-slot-{{ $key }}" class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold text-slate-600 sm:px-3 sm:py-1 sm:text-xs">MENUNGGU</span>
                                </div>
                                <div id="slot-content-{{ $key }}" class="rounded-lg border border-dashed border-slate-200 bg-slate-50 py-3 text-center transition-colors duration-300 sm:rounded-xl sm:py-5 md:py-8">
                                    <span id="icon-slot-{{ $key }}" class="text-4xl block mb-2">🚗</span>
                                    <span id="text-slot-{{ $key }}" class="font-extrabold text-sm text-slate-600">MENGECEK...</span>
                                    <span id="plat-slot-{{ $key }}" class="mt-1 block text-[10px] font-bold text-slate-200/90">Siap digunakan</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FIREBASE SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        let userState = @json($userPayload);
        let latestSlots = {};
        let lastDetectedSlotForUser = null;
        let lastKnownFullState = null;

        document.addEventListener('DOMContentLoaded', function () {
            setProfessionalVehicleIcons();
            checkSavedUserSlot();
            renderParkingHistory();
            renderParkingNotifications();
            switchDashboardTab('overview');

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

            database.ref('smartpark/slots').on('value', (snapshot) => {
                const data = snapshot.val();
                if (!data) return;
                latestSlots = data;

                let countTerisi = 0;

                ['a', 'b', 'c'].forEach((k) => {
                    const slotData = data[`slot_${k}`] || { status: 'KOSONG' };
                    const badge = document.getElementById(`badge-slot-${k}`);
                    const text = document.getElementById(`text-slot-${k}`);
                    const icon = document.getElementById(`icon-slot-${k}`);
                    const platEl = document.getElementById(`plat-slot-${k}`);
                    const occupied = String(slotData.status || '').toUpperCase() === 'TERISI';
                    const plateLabel = getPlateOrCodeLabel(slotData);

                    if (occupied) {
                        countTerisi++;
                        updateSlotCard(k, true);
                        badge.innerText = 'TERISI';
                        badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700';
                        text.innerText = 'SLOT TERISI';
                        if (icon) icon.style.opacity = '1';
                        if (platEl) platEl.innerText = plateLabel || (slotData.waktu_parkir ? `Sejak ${slotData.waktu_parkir}` : 'Kendaraan terdeteksi');
                    } else {
                        updateSlotCard(k, false);
                        badge.innerText = 'KOSONG';
                        badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                        text.innerText = 'SIAP DIGUNAKAN';
                        if (icon) icon.style.opacity = '0.25';
                        if (platEl) platEl.innerText = 'Tersedia untuk parkir';
                    }
                });

                checkAutoDetectedVehicle(data);
                checkSavedUserSlot();

                const totalSlot = 3;
                const countTersedia = totalSlot - countTerisi;
                const isFullNow = countTersedia === 0;
                if (lastKnownFullState !== null && lastKnownFullState !== isFullNow) {
                    addParkingNotification(isFullNow
                        ? 'Area parkir saat ini penuh (3/3 slot terisi).'
                        : `Slot parkir kembali tersedia (${countTersedia} slot kosong).`);
                    renderParkingNotifications();
                }
                lastKnownFullState = isFullNow;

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

        function normalizeCode(val) {
            return String(val || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        function getPlateOrCodeLabel(slotData) {
            const kode = slotData.kode_unik && slotData.kode_unik !== '-' ? slotData.kode_unik : '';
            const myPlate = normalizeCode(userState.vehicle_plate);
            const slotPlate = normalizeCode(slotData.plat);
            if (myPlate && slotPlate === myPlate) {
                return `Kendaraanmu (${userState.vehicle_plate})`;
            }
            return kode ? `Kode: ${kode}` : '';
        }

        function checkAutoDetectedVehicle(slots) {
            const banner = document.getElementById('auto-vehicle-banner');
            const title = document.getElementById('auto-vehicle-title');
            const detail = document.getElementById('auto-vehicle-detail');
            if (!banner || (!userState.vehicle_plate && !userState.parking_code)) return;

            const myPlate = normalizeCode(userState.vehicle_plate);
            const myCode = normalizeCode(userState.parking_code);

            let matchedSlot = null;
            let matchedData = null;

            ['a', 'b', 'c'].forEach((k) => {
                const s = slots[`slot_${k}`] || {};
                if (String(s.status || '').toUpperCase() !== 'TERISI') return;
                const sPlate = normalizeCode(s.plat);
                const sCode = normalizeCode(s.kode_unik);
                if ((myPlate && sPlate === myPlate) || (myCode && sCode === myCode)) {
                    matchedSlot = `SLOT ${k.toUpperCase()}`;
                    matchedData = s;
                }
            });

            if (matchedSlot) {
                banner.classList.remove('hidden');
                title.innerText = `Kendaraanmu (${userState.vehicle_plate}) terdeteksi di ${matchedSlot}!`;
                detail.innerText = `Kode unik: ${matchedData.kode_unik || userState.parking_code || '-'}${matchedData.waktu_parkir ? ` • Masuk: ${matchedData.waktu_parkir}` : ''}`;
                if (lastDetectedSlotForUser !== matchedSlot) {
                    lastDetectedSlotForUser = matchedSlot;
                    addParkingNotification(`Kamera AI mendeteksi kendaraanmu (${userState.vehicle_plate}) di ${matchedSlot}.`);
                    renderParkingNotifications();
                }
            } else {
                lastDetectedSlotForUser = null;
                banner.classList.add('hidden');
            }
        }

        async function saveUserSlot(selectedSlot) {
            if (!selectedSlot) return;

            try {
                const response = await fetch('{{ route('user.parking') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ action: 'save', slot: selectedSlot }),
                });
                const result = await response.json();
                if (response.ok && result.user) {
                    userState = result.user;
                }
            } catch (e) {
                console.warn('Gagal sinkron ke server:', e);
            }

            addParkingNotification(`Lokasi kendaraan disimpan di ${selectedSlot} (tersinkron ke Mobile App).`);
            checkSavedUserSlot();
            renderParkingHistory();
            renderParkingNotifications();
        }

        async function clearUserSlot() {
            try {
                const response = await fetch('{{ route('user.parking') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ action: 'clear' }),
                });
                const result = await response.json();
                if (response.ok && result.user) {
                    userState = result.user;
                }
            } catch (e) {
                console.warn('Gagal sinkron ke server:', e);
            }

            ['card-slot-a', 'card-slot-b', 'card-slot-c'].forEach(id => {
                const card = document.getElementById(id);
                if (card) card.classList.remove('ring-4', 'ring-orange-500');
            });

            addParkingNotification('Sesi parkir telah ditandai selesai.');
            checkSavedUserSlot();
            renderParkingHistory();
            renderParkingNotifications();
        }

        function checkSavedUserSlot() {
            const savedSlot = userState.active_parking_slot;
            const savedTime = userState.active_parking_time;

            const statusEl = document.getElementById('user-park-status');
            const clearBtn = document.getElementById('btn-clear-slot');

            if (savedSlot) {
                const key = savedSlot.split(' ')[1]?.toLowerCase();
                const liveSlot = latestSlots[`slot_${key}`];
                const liveNote = liveSlot && String(liveSlot.status || '').toUpperCase() === 'KOSONG'
                    ? ' <span class="text-amber-300">(Sensor membaca slot ini sedang kosong)</span>'
                    : '';

                statusEl.innerHTML = `Kendaraan Anda ditandai di <b class="text-white underline">${savedSlot}</b>${savedTime ? ` sejak pukul <b>${savedTime}</b>` : ''}.${liveNote}`;
                clearBtn.classList.remove('hidden');

                const targetCardId = 'card-slot-' + key;
                ['card-slot-a', 'card-slot-b', 'card-slot-c'].forEach(id => {
                    const card = document.getElementById(id);
                    if (card) {
                        card.classList.toggle('ring-4', id === targetCardId);
                        card.classList.toggle('ring-orange-500', id === targetCardId);
                    }
                });
                updateSavedSlotButtons(savedSlot);
            } else {
                statusEl.innerText = 'Anda belum menandai slot tempat parkir Anda saat ini.';
                clearBtn.classList.add('hidden');
                updateSavedSlotButtons(null);
            }
        }

        function updateSlotCard(slot, occupied) {
            const card = document.getElementById(`card-slot-${slot}`);
            const label = document.getElementById(`slot-label-${slot}`);
            const content = document.getElementById(`slot-content-${slot}`);
            const text = document.getElementById(`text-slot-${slot}`);
            if (!card || !label || !content || !text) return;

            card.classList.remove('bg-white', 'border-slate-200', 'bg-rose-600', 'border-rose-700', 'bg-emerald-600', 'border-emerald-700', 'text-white');
            label.classList.remove('text-slate-800', 'text-white');
            content.classList.remove('bg-slate-50', 'border-slate-200', 'bg-rose-700/40', 'border-rose-300/50', 'bg-emerald-700/40', 'border-emerald-300/50');
            text.classList.remove('text-slate-600', 'text-rose-600', 'text-emerald-600', 'text-white');
            text.style.color = '#ffffff';
            text.style.fontWeight = '900';
            text.style.textShadow = '0 1px 2px rgba(15, 23, 42, .45)';

            if (occupied) {
                card.classList.add('bg-rose-600', 'border-rose-700', 'text-white');
                label.classList.add('text-white');
                content.classList.add('bg-rose-700/40', 'border-rose-300/50');
                text.classList.add('text-white');
            } else {
                card.classList.add('bg-emerald-600', 'border-emerald-700', 'text-white');
                label.classList.add('text-white');
                content.classList.add('bg-emerald-700/40', 'border-emerald-300/50');
                text.classList.add('text-white');
            }
        }

        function updateSavedSlotButtons(selectedSlot) {
            ['A', 'B', 'C'].forEach(slot => {
                const button = document.getElementById(`save-slot-${slot.toLowerCase()}`);
                if (!button) return;

                const selected = selectedSlot === `SLOT ${slot}`;
                button.classList.toggle('bg-orange-500', selected);
                button.classList.toggle('border-orange-300', selected);
                button.classList.toggle('bg-slate-800', !selected);
                button.classList.toggle('border-slate-700', !selected);
                button.classList.toggle('ring-2', selected);
                button.classList.toggle('ring-orange-300', selected);
                const label = button.querySelector('span:first-child');
                if (label) {
                    label.className = `block text-xs font-black uppercase tracking-wider ${selected ? 'text-white' : 'text-slate-300'}`;
                }
                button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
        }

        function addParkingNotification(message) {
            const notifications = JSON.parse(localStorage.getItem('parking_notifications') || '[]');
            notifications.unshift({ message, time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) });
            localStorage.setItem('parking_notifications', JSON.stringify(notifications.slice(0, 5)));
        }

        function renderParkingHistory() {
            const target = document.getElementById('parking-history');
            if (!target) return;
            const history = Array.isArray(userState.parking_history) ? userState.parking_history : [];
            target.innerHTML = history.length ? history.map(item => `
                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                    <div><p class="text-sm font-bold text-slate-800">${item.action} - ${item.slot}</p><p class="text-xs text-slate-500">${item.time}</p></div>
                    <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700">Tersimpan</span>
                </div>`).join('') : '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada riwayat parkir di akun ini.</p>';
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
                overview: document.getElementById('overview-panel'),
                slot: document.getElementById('slot-panel'),
                history: document.getElementById('history-panel'),
                info: document.getElementById('info-panel'),
            };
            const buttons = {
                overview: document.getElementById('tab-overview'),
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
