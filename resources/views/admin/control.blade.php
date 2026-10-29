<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Panel Kontrol Admin - SmartPark ITH') }}
            </h2>
            <span class="text-xs font-semibold px-3 py-1 bg-purple-100 text-purple-700 rounded-full mt-2 sm:mt-0 w-max">
                🛡️ Akses Administrator
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- BANNER INFORMASI AKSES -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 rounded-2xl shadow-sm flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold">Hak Akses Admin Terverifikasi</h3>
                    <p class="text-sm text-blue-100 mt-1">Anda memiliki kontrol penuh atas manajemen sistem parkir Institut Teknologi Bacharuddin Jusuf Habibie.</p>
                </div>
                <div class="hidden md:block text-4xl">
                    ⚙️
                </div>
            </div>

            <!-- GRID KONTROL UTAMA & STATUS PERANGKAT -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- KARTU KONTROL GERBANG -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-lg font-bold text-gray-800">Kontrol Gerbang Otomatis</h3>
                            <span id="current-gate-status" class="px-3 py-1 text-xs font-extrabold rounded-full bg-gray-100 text-gray-600 uppercase">
                                MEMUAT...
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mb-6">Ubah status servo gerbang parkir secara manual untuk keperluan darurat atau pengujian.</p>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="grid grid-cols-2 gap-4">
                        <button type="button" id="btn-open-gate" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                            <span>🔓</span> Buka Gerbang
                        </button>
                        <button type="button" id="btn-close-gate" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                            <span>🔒</span> Tutup Gerbang
                        </button>
                    </div>
                </div>

                <!-- KARTU STATUS PERANGKAT & HARDWARE -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3">Status Perangkat & Sistem</h3>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">📟</span>
                            <div>
                                <p class="text-xs font-medium text-gray-400">Mikrokontroler Utama</p>
                                <p class="text-sm font-bold text-gray-700">ESP32 (MicroPython)</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold bg-emerald-100 text-emerald-700 rounded-full">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span> Online
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🔥</span>
                            <div>
                                <p class="text-xs font-medium text-gray-400">Database Sync</p>
                                <p class="text-sm font-bold text-gray-700">Firebase Realtime DB</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-bold bg-blue-100 text-blue-700 rounded-full">
                            Active
                        </span>
                    </div>
                </div>

            </div>

            <!-- TABEL LOG AKTIVITAS PARKIR -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Aktivitas Kendaraan</h3>
                    <button class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Lihat Semua Log →
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Waktu</th>
                                <th scope="col" class="px-4 py-3.5">Slot Parkir</th>
                                <th scope="col" class="px-4 py-3.5">Plat Nomor</th>
                                <th scope="col" class="px-4 py-3.5">Status Kendaraan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3.5 font-medium text-gray-900">09:45 WITA</td>
                                <td class="px-4 py-3.5 font-bold text-gray-700">Slot A</td>
                                <td class="px-4 py-3.5 font-mono text-gray-800 font-semibold">DD 1234 AB</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700">
                                        Parkir (Terisi)
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3.5 font-medium text-gray-900">09:30 WITA</td>
                                <td class="px-4 py-3.5 font-bold text-gray-700">Slot B</td>
                                <td class="px-4 py-3.5 font-mono text-gray-800 font-semibold">DP 5678 CD</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">
                                        Keluar (Kosong)
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>