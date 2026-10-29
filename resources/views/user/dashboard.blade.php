<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Informasi Parkir Kampus ITH') }}
            </h2>
            <span class="text-xs font-semibold px-3 py-1 bg-blue-100 text-blue-700 rounded-full mt-2 sm:mt-0 w-max">
                🎓 Akses Mahasiswa & Dosen
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- BANNER SELAMAT DATANG -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-6 rounded-2xl shadow-sm flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold">Selamat Datang di SmartPark ITH!</h3>
                    <p class="text-sm text-emerald-100 mt-1">Cek ketersediaan slot parkir secara langsung sebelum menuju ke area parkir kampus.</p>
                </div>
                <div class="hidden md:block text-4xl">
                    🏍️
                </div>
            </div>

            <!-- STATUS KETERSEDIAAN UTAMA -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Status Ketersediaan Area Parkir</p>
                <div id="general-status" class="inline-flex items-center gap-3 px-8 py-3 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-xl">
                    <span class="w-3.5 h-3.5 bg-emerald-500 rounded-full animate-ping"></span>
                    <span>TERSEDIA (2 SLOT)</span>
                </div>
            </div>

            <!-- KARTU SLOT PARKIR (SLOT A & B) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- SLOT A -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">Lokasi Parkir</p>
                        <h4 class="text-xl font-black text-gray-800">SLOT A</h4>
                    </div>
                    <span id="badge-slot-a" class="px-4 py-2 text-sm font-extrabold rounded-xl bg-emerald-100 text-emerald-700">
                        KOSONG
                    </span>
                </div>

                <!-- SLOT B -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">Lokasi Parkir</p>
                        <h4 class="text-xl font-black text-gray-800">SLOT B</h4>
                    </div>
                    <span id="badge-slot-b" class="px-4 py-2 text-sm font-extrabold rounded-xl bg-emerald-100 text-emerald-700">
                        KOSONG
                    </span>
                </div>

            </div>

            <!-- PANDUAN PENGGUNAAN -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-3">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Petunjuk Parkir:</h4>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>Jika status <span class="font-bold text-emerald-600">TERSEDIA</span>, silakan masuk dan gunakan slot yang tidak berindikator terisi.</li>
                    <li>Gerbang palang akan terbuka otomatis saat kendaraan Anda terdeteksi di pintu masuk.</li>
                    <li>Harap parkir dengan rapi sesuai dengan batas garis slot yang tersedia.</li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>