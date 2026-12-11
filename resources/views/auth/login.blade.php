<x-guest-layout>
    <div class="mb-7">
        <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-[11px] font-black uppercase tracking-[.18em] text-orange-700">SPARK ITH</span>
        <h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Selamat datang kembali</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masuk untuk memantau parkir secara real-time.</p>
    </div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm font-semibold text-slate-500 underline-offset-4 transition hover:text-orange-700 hover:underline focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" aria-label="Masuk" style="background-color:#ea580c;color:#ffffff;display:inline-flex;align-items:center;justify-content:center;min-height:48px;" class="w-full gap-2 rounded-xl border border-transparent px-7 py-3 text-sm font-bold shadow-lg shadow-orange-500/20 transition-all hover:-translate-y-0.5 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 sm:w-auto">
                <span class="mr-2">→</span>{{ __('Masuk') }}
            </button>
        </div>
        @if (Route::has('register'))
            <p class="mt-7 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-orange-600 underline-offset-4 transition hover:text-orange-700 hover:underline">Daftar sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
