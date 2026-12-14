<section>
    <header>
        <h2 class="text-lg font-black text-slate-900">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm leading-6 text-slate-500">
            {{ __('Perbarui nama dan alamat email yang digunakan untuk akun SPARK ITH.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Alamat email kamu belum diverifikasi.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-orange-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                            {{ __('Kirim ulang email verifikasi') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Link verifikasi baru sudah dikirim ke email kamu.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="vehicle_plate" :value="__('Nomor Plat Kendaraan')" />
            <x-text-input id="vehicle_plate" name="vehicle_plate" type="text" class="mt-1 block w-full uppercase font-mono" :value="old('vehicle_plate', $user->vehicle_plate)" placeholder="Contoh: DB 3630 EN" autocomplete="off" />
            <p class="mt-1 text-xs text-slate-500">
                Terhubung otomatis ke Web &amp; Aplikasi Mobile SPARK ITH.
                @if($user->computedParkingCode())
                    Kode unik OCR kendaraanmu: <strong class="font-mono text-orange-600">{{ $user->computedParkingCode() }}</strong>
                @endif
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('vehicle_plate')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="min-h-[44px] rounded-xl">{{ __('Simpan perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Perubahan tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
