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
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Kirim perintah manual ke hardware dan pantau hasil eksekusinya dalam satu tempat.</p>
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
                    <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan tombol berikut untuk membuka atau menutup palang melalui Firebase ke ESP32.</p>
                    <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button type="button" onclick="setGerbang('OPEN', true)" class="flex min-h-[56px] items-center justify-center gap-3 rounded-2xl bg-emerald-600 px-4 py-4 text-sm font-black text-white shadow-md transition hover:bg-emerald-700 hover:shadow-lg md:text-base"><span aria-hidden="true" class="text-xl">&#8594;</span> BUKA GERBANG</button>
                        <button type="button" onclick="setGerbang('CLOSE')" class="flex min-h-[56px] items-center justify-center gap-3 rounded-2xl bg-rose-600 px-4 py-4 text-sm font-black text-white shadow-md transition hover:bg-rose-700 hover:shadow-lg md:text-base"><span aria-hidden="true" class="text-xl">&#8592;</span> TUTUP GERBANG</button>
                    </div>
                    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200/60 bg-amber-50 p-4 text-xs font-medium leading-5 text-amber-800"><span aria-hidden="true" class="text-base">&#9888;</span><span><b>Catatan operasi:</b> Perintah buka manual dapat melewati batas slot penuh. Pastikan area gerbang aman sebelum mengirim perintah.</span></div>
                </section>

                <aside class="space-y-4">
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                        <div class="flex items-center justify-between"><div><span class="text-xs font-black uppercase tracking-wider text-slate-500">Ringkasan operasi</span><h4 class="mt-1 text-lg font-black text-slate-900">Kondisi gerbang</h4></div><span id="gate-live-dot" class="h-3 w-3 rounded-full bg-slate-300"></span></div>
                        <div class="mt-5 grid grid-cols-2 gap-3"><div class="rounded-2xl bg-slate-50 p-4"><span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Status live</span><strong id="gate-live-status" class="mt-1 block text-xl font-black text-slate-800">-</strong></div><div class="rounded-2xl bg-slate-50 p-4"><span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Durasi buka</span><strong id="gate-open-duration" class="mt-1 block text-xl font-black text-slate-800">-</strong></div></div>
                        <p id="gate-live-detail" class="mt-4 text-xs font-semibold text-slate-500">Menunggu sinkronisasi Firebase...</p>
                    </section>
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                        <span class="text-xs font-black uppercase tracking-wider text-orange-600">Panduan cepat</span><h4 class="mt-1 text-lg font-black text-slate-900">Alur operasi admin</h4>
                        <ol class="mt-4 space-y-3 text-sm text-slate-600"><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">1</span><span>Cek status slot di dashboard monitoring.</span></li><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">2</span><span>Gunakan buka gerbang hanya untuk kebutuhan manual.</span></li><li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">3</span><span>Tutup kembali setelah kendaraan melewati palang.</span></li></ol>
                    </section>
                </aside>
            </div>

            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"><div><span class="text-xs font-black uppercase tracking-wider text-slate-500">Audit perintah</span><h4 class="mt-1 text-lg font-extrabold text-slate-800">Aktivitas gerbang</h4></div><button type="button" onclick="clearGateCommandHistory()" class="w-fit text-xs font-bold text-slate-400 transition hover:text-rose-600">Bersihkan log lokal</button></div>
                <div id="gate-command-history" class="mt-5 space-y-3"><p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada perintah dari perangkat ini.</p></div>
                <div class="mt-5 overflow-x-auto"><table class="w-full min-w-[620px] text-left text-sm text-slate-600"><thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700"><tr><th class="rounded-l-xl px-4 py-3 md:px-6 md:py-4">Waktu</th><th class="px-4 py-3 md:px-6 md:py-4">Status</th><th class="px-4 py-3 md:px-6 md:py-4">Keterangan</th><th class="rounded-r-xl px-4 py-3 md:px-6 md:py-4">Sumber</th></tr></thead><tbody class="divide-y divide-slate-100 font-medium"><tr><td class="px-4 py-4 font-bold text-slate-900 md:px-6">Real-time</td><td class="px-4 py-4 md:px-6"><span id="badge-gate-log" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">MENUNGGU</span></td><td class="px-4 py-4 md:px-6">Sinkronisasi Firebase</td><td class="px-4 py-4 text-xs text-slate-400 md:px-6">Live</td></tr></tbody></table></div>
            </section>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>
    <script>
        let database;
        let gateOpenedAt = null;

        document.addEventListener('DOMContentLoaded', function () {
            const firebaseConfig = { apiKey: "AIzaSyAVhAhvBvqthnuA6Wxk2pbdHUPkcisRJXs", authDomain: "smartpark-ith.firebaseapp.com", databaseURL: "https://smartpark-ith-default-rtdb.firebaseio.com", projectId: "smartpark-ith", storageBucket: "smartpark-ith.firebasestorage.app", messagingSenderId: "171661763721", appId: "1:171661763721:web:b284dfba58231906581258", measurementId: "G-98SRBK4T7D" };
            if (!firebase.apps.length) firebase.initializeApp(firebaseConfig);
            database = firebase.database();
            renderGateCommandHistory();
            database.ref('smartpark/gate').on('value', (snapshot) => {
                const gateVal = String(snapshot.val() || 'CLOSE').toUpperCase();
                gateOpenedAt = gateVal === 'OPEN' ? (gateOpenedAt || Date.now()) : null;
                updateGateStatus(gateVal);
                refreshGateDuration();
            });
            setInterval(refreshGateDuration, 5000);
        });

        function updateGateStatus(status) {
            const isOpen = status === 'OPEN';
            const color = isOpen ? 'text-emerald-600' : 'text-rose-600';
            const statusEl = document.getElementById('status-gerbang-text');
            const liveStatus = document.getElementById('gate-live-status');
            const liveDetail = document.getElementById('gate-live-detail');
            const badgeLog = document.getElementById('badge-gate-log');
            const dot = document.getElementById('gate-live-dot');
            if (statusEl) { statusEl.className = `text-xl font-black uppercase ${color}`; statusEl.innerText = isOpen ? 'TERBUKA' : 'TERTUTUP'; }
            if (liveStatus) { liveStatus.className = `mt-1 block text-xl font-black ${color}`; liveStatus.innerText = isOpen ? 'OPEN' : 'CLOSE'; }
            if (liveDetail) liveDetail.innerText = isOpen ? 'Palang sedang menerima status buka.' : 'Palang dalam kondisi aman dan tertutup.';
            if (dot) dot.className = `h-3 w-3 rounded-full ${isOpen ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'}`;
            if (badgeLog) { badgeLog.innerText = isOpen ? 'OPEN' : 'CLOSE'; badgeLog.className = `rounded-full px-3 py-1 text-xs font-bold ${isOpen ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'}`; }
        }

        function refreshGateDuration() { const target = document.getElementById('gate-open-duration'); if (target) target.innerText = gateOpenedAt ? formatElapsed(Date.now() - gateOpenedAt) : '-'; }
        function formatElapsed(milliseconds) { const seconds = Math.max(0, Math.floor(milliseconds / 1000)); if (seconds < 60) return `${seconds} dtk`; const minutes = Math.floor(seconds / 60); return minutes < 60 ? `${minutes} mnt` : `${Math.floor(minutes / 60)}j ${minutes % 60}m`; }

        async function setGerbang(status, override = false) {
            const buttons = document.querySelectorAll('button[onclick^="setGerbang"]');
            buttons.forEach(button => { button.disabled = true; button.classList.add('opacity-60', 'cursor-wait'); });
            try {
                const response = await fetch('{{ route('admin.gate') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ status, override }) });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Perintah gerbang gagal dikirim.');
                addGateCommandHistory(status, override);
            } catch (error) { window.alert(error.message || 'Perintah gerbang gagal dikirim.'); }
            finally { buttons.forEach(button => { button.disabled = false; button.classList.remove('opacity-60', 'cursor-wait'); }); }
        }

        function addGateCommandHistory(status, override) { const history = JSON.parse(localStorage.getItem('smartpark_gate_commands') || '[]'); history.unshift({ status, override, time: new Date().toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) }); localStorage.setItem('smartpark_gate_commands', JSON.stringify(history.slice(0, 6))); renderGateCommandHistory(); }
        function renderGateCommandHistory() { const target = document.getElementById('gate-command-history'); if (!target) return; const history = JSON.parse(localStorage.getItem('smartpark_gate_commands') || '[]'); target.innerHTML = history.length ? history.map(item => `<div class="flex flex-col gap-1 rounded-xl bg-slate-50 px-4 py-3 text-sm sm:flex-row sm:items-center sm:justify-between"><span class="font-bold text-slate-700">Gerbang ${item.status === 'OPEN' ? 'dibuka' : 'ditutup'}${item.override ? ' (override admin)' : ''}</span><span class="text-xs font-semibold text-slate-400">${item.time}</span></div>`).join('') : '<p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada perintah dari perangkat ini.</p>'; }
        function clearGateCommandHistory() { localStorage.removeItem('smartpark_gate_commands'); renderGateCommandHistory(); }
    </script>
</x-app-layout>
