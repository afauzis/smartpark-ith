<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-black uppercase tracking-[.2em] text-orange-600">SPARK ITH</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-900">Selamat datang kembali</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk memantau parkir secara real-time.</p>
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

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-orange-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" aria-label="Masuk" style="background-color:#ea580c;color:#ffffff;display:inline-flex;align-items:center;justify-content:center;min-height:48px;" class="w-full sm:w-auto gap-2 px-7 py-3 border border-transparent rounded-xl font-bold text-sm hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 shadow-lg shadow-orange-500/20 hover:-translate-y-0.5 transition-all">
                <span class="mr-2">→</span>{{ __('Masuk') }}
            </button>
        </div>
    </form>
</x-guest-layout>
