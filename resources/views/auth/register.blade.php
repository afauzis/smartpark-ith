<x-guest-layout>
    <div class="mb-7">
        <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-[11px] font-black uppercase tracking-[.18em] text-orange-700">SPARK ITH</span>
        <h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Buat akun baru</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Daftar untuk mengakses fitur parkir yang lebih personal.</p>
    </div>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Vehicle Plate (Optional) -->
        <div class="mt-4">
            <x-input-label for="vehicle_plate" :value="__('Nomor Plat Kendaraan (Opsional)')" />
            <x-text-input id="vehicle_plate" class="block mt-1 w-full uppercase" type="text" name="vehicle_plate" :value="old('vehicle_plate')" placeholder="Contoh: DB 3630 EN" autocomplete="off" />
            <p class="mt-1 text-xs text-slate-500">Digunakan untuk mencocokkan kendaraanmu secara otomatis saat terbaca kamera AI.</p>
            <x-input-error :messages="$errors->get('vehicle_plate')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
            <a class="rounded-md text-sm font-semibold text-slate-500 underline-offset-4 transition hover:text-orange-700 hover:underline focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full justify-center sm:w-auto">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
