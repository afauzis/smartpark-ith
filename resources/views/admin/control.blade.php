<x-app-layout>
    <x-slot name="header">
        <script src="https://cdn.tailwindcss.com"></script>
        <h2 class="text-xl font-extrabold leading-tight text-slate-800">{{ __('Panel Kontrol Gerbang & Riwayat') }}</h2>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-5 md:py-10">
        <div class="dashboard-shell mx-auto max-w-7xl space-y-5 px-4 sm:px-6 md:space-y-8 lg:px-8">
            <section class="flex flex-col items-start justify-between gap-5 rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm md:flex-row md:items-center md:p-8">
                <div>
                    <span class="mb-2 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-700">Manual override &amp; operations</span>
                    <h3 class="text-2xl font-black text-slate-900">Kontrol palang gerbang</h3>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Kirim perintah manual override ke ESP32 (membuka servo selama 4 detik lalu menutup otomatis, termasuk saat 3 slot penuh).</p>
                </div>
                <div class="flex w-full items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 md:w-auto md:px-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Status palang</span>
                    <span id="status-gerbang-text" class="text-xl font-black uppercase text-slate-800">MEMUAT...</span>
                </div>
            </section>

            <div class="grid gap-5 lg:grid-cols-[1.15fr_.85fr] lg:items-start">
                <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div><span class="text-xs font-black uppercase tracking-wider text-orange-600">Perintah manual</span><h4 class="mt-1 text-lg font-extrabold text-slate-800">Eksekusi perintah gerbang</h4></div>
                        <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-amber-800">Admin override</span>
                    </div>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Saat tombol fisik maket terkunci karena parkir penuh (3/3 slot terisi), Admin tetap dapat membuka palang melalui Web maupun Aplikasi Mobile.</p>
                    <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button type="button" onclick="setGerbang('OPEN', true)" class="flex min-h-[56px] items-center justify-center gap-3 rounded-2xl bg-emerald-600 px-4 py-4 text-sm font-black text-white shadow-md transition hover:bg-emerald-700 hover:shadow-lg md:text-base"><span aria-hidden="true" class="text-xl">&#8594;</span> BUKA GERBANG (4 DETIK)</button>
                        <button type="button" onclick="setGerbang('CLOSE', false)" class="flex min-h-[56px] items-center justify-center gap-3 rounded-2xl bg-slate-800 px-4 py-4 text-sm font-black text-white shadow-md transition hover:bg-slate-900 hover:shadow-lg md:text-base"><span aria-hidden="true" class="text-xl">&#8634;</span> RESET SINYAL FIREBASE</button>
                    </div>
                    <div id="gate-feedback" class="mt-4 hidden rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800"></div>
                    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200/60 bg-amber-50 p-4 text-xs font-medium leading-5 text-amber-800"><span aria-hidden="true" class="text-base">&#9888;</span><span><b>Mekanisme Hardware ESP32:</b> Servo membuka ke sudut 15° selama <b>4 detik</b> lalu menutup otomatis ke 90° dengan cooldown tombol fisik <b>3 detik</b>.</span></div>
                </section>

                <aside class="space-y-4">
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                        <div class="flex items-center justify-between"><div><span class="text-xs font-black uppercase tracking-wider text-slate-500">Ringkasan operasi</span><h4 class="mt-1 text-lg font-black text-slate-900">Kondisi gerbang</h4></div><span id="gate-live-dot" class="h-3 w-3 rounded-full bg-slate-300"></span></div>
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-slate-50 p-4"><span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Sinyal Firebase</span><strong id="gate-live-status" class="mt-1 block text-xl font-black text-slate-800">-</strong></div>
                            <div class="rounded-2xl bg-slate-50 p-4"><span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Sumber terakhir</span><strong id="gate-last-source" class="mt-1 block truncate text-sm font-black text-slate-800">-</strong></div>
                        </div>
                        <p id="gate-live-detail" class="mt-4 text-xs font-semibold text-slate-500">Menunggu sinkronisasi Firebase...</p>
                    </section>
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                        <span class="text-xs font-black uppercase tracking-wider text-orange-600">Panduan cepat</span><h4 class="mt-1 text-lg font-black text-slate-900">Alur operasi gerbang</h4>
                        <ol class="mt-4 space-y-3 text-sm text-slate-600"><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">1</span><span>Pengendara menekan push-button fisik &amp; kamera AI mencatat antrean plat.</span></li><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">2</span><span>Jika 3 slot penuh, push-button otomatis dikunci oleh ESP32.</span></li><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">3</span><span>Admin dapat melakukan override dari Web maupun Mobile App kapan saja.</span></li></ol>
                    </section>
                </aside>
            </div>

            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-orange-600">Sinkron Web &amp; Mobile</span>
                        <h4 class="mt-1 text-lg font-extrabold text-slate-800">Log audit perintah gerbang (Real-Time Firebase)</h4>
                    </div>
                    <span id="gate-log-count" class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">0 catatan</span>
                </div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-sm text-slate-600">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="rounded-l-xl px-4 py-3 md:px-6 md:py-4">Waktu</th>
                                <th class="px-4 py-3 md:px-6 md:py-4">Perintah</th>
                                <th class="px-4 py-3 md:px-6 md:py-4">Admin</th>
                                <th class="rounded-r-xl px-4 py-3 md:px-6 md:py-4">Sumber</th>
                            </tr>
                        </thead>
                        <tbody id="gate-audit-tbody" class="divide-y divide-slate-100 font-medium">
                            <tr><td colspan="4" class="px-4 py-5 text-center text-sm text-slate-400">Memuat riwayat perintah gerbang dari Firebase...</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    <script>
        let database;
        let servoCountdownTimer = null;

        document.addEventListener('DOMContentLoaded', function () {
            const firebaseConfig = { apiKey: "AIzaSyAVhAhvBvqthnuA6Wxk2pbdHUPkcisRJXs", authDomain: "smartpark-ith.firebaseapp.com", databaseURL: "https://smartpark-ith-default-rtdb.firebaseio.com", projectId: "smartpark-ith", storageBucket: "smartpark-ith.firebasestorage.app", messagingSenderId: "171661763721", appId: "1:171661763721:web:b284dfba58231906581258", measurementId: "G-98SRBK4T7D" };
            if (!firebase.apps.length) firebase.initializeApp(firebaseConfig);
            database = firebase.database();

            database.ref('smartpark').on('value', (snapshot) => {
                const data = snapshot.val() || {};
                const gateVal = String(data.gate || 'CLOSE').toUpperCase();
                const lastSource = data.gate_last_source ? `${data.gate_last_source} (${data.gate_last_actor || 'Admin'})` : 'Standby ESP32';
                const sourceEl = document.getElementById('gate-last-source');
                if (sourceEl) sourceEl.innerText = lastSource;

                updateGateStatus(gateVal, Number(data.gate_updated_at || 0));
                renderGateAuditTable(data.gate_logs || {});
            });
        });

        function updateGateStatus(status, updatedAtMs) {
            const elapsedSinceCommand = updatedAtMs > 0 ? Date.now() - updatedAtMs : 999999;
            const servoActivelyOpening = status === 'OPEN' || elapsedSinceCommand < 4500;
            const color = servoActivelyOpening ? 'text-emerald-600' : 'text-slate-800';
            const statusEl = document.getElementById('status-gerbang-text');
            const liveStatus = document.getElementById('gate-live-status');
            const liveDetail = document.getElementById('gate-live-detail');
            const dot = document.getElementById('gate-live-dot');

            if (statusEl) {
                statusEl.className = `text-xl font-black uppercase ${color}`;
                statusEl.innerText = servoActivelyOpening ? 'MEMBUKA (4 DTK)' : 'TERTUTUP';
            }
            if (liveStatus) {
                liveStatus.className = `mt-1 block text-xl font-black ${color}`;
                liveStatus.innerText = status;
            }
            if (liveDetail) {
                liveDetail.innerText = servoActivelyOpening
                    ? 'Servo ESP32 sedang membuka palang (otomatis menutup setelah 4 detik).'
                    : 'Palang dalam kondisi aman & tertutup (90°).';
            }
            if (dot) {
                dot.className = `h-3 w-3 rounded-full ${servoActivelyOpening ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'}`;
            }
        }

        function renderGateAuditTable(logsObj) {
            const tbody = document.getElementById('gate-audit-tbody');
            const countEl = document.getElementById('gate-log-count');
            if (!tbody) return;

            const entries = Object.values(logsObj || {})
                .filter(item => item && typeof item === 'object')
                .sort((a, b) => Number(b.timestamp_ms || 0) - Number(a.timestamp_ms || 0))
                .slice(0, 12);

            if (countEl) countEl.innerText = `${entries.length} catatan terbaru`;

            if (!entries.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-5 text-center text-sm text-slate-400">Belum ada perintah manual gerbang yang tercatat di Firebase.</td></tr>';
                return;
            }

            tbody.innerHTML = entries.map(item => {
                const isOpen = String(item.status || '').toUpperCase() === 'OPEN';
                const badgeClass = isOpen ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700';
                const label = isOpen ? (item.override ? 'OPEN (OVERRIDE)' : 'OPEN') : 'CLOSE';
                return `<tr>
                    <td class="px-4 py-3.5 font-bold text-slate-900 md:px-6">${item.time || '-'}</td>
                    <td class="px-4 py-3.5 md:px-6"><span class="rounded-full px-3 py-1 text-xs font-bold ${badgeClass}">${label}</span></td>
                    <td class="px-4 py-3.5 font-semibold text-slate-700 md:px-6">${item.actor || 'Admin'}</td>
                    <td class="px-4 py-3.5 text-xs font-bold text-orange-600 md:px-6">${item.source || 'Web Admin'}</td>
                </tr>`;
            }).join('');
        }

        async function setGerbang(status, override = true) {
            const buttons = document.querySelectorAll('button[onclick^="setGerbang"]');
            const feedback = document.getElementById('gate-feedback');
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
                if (feedback) {
                    feedback.innerText = result.message || 'Perintah berhasil dikirim ke ESP32.';
                    feedback.classList.remove('hidden');
                    clearTimeout(servoCountdownTimer);
                    servoCountdownTimer = setTimeout(() => feedback.classList.add('hidden'), 5000);
                }
            } catch (error) {
                window.alert(error.message || 'Perintah gerbang gagal dikirim.');
            } finally {
                buttons.forEach(button => { button.disabled = false; button.classList.remove('opacity-60', 'cursor-wait'); });
            }
        }
    </script>
</x-app-layout>
