<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
            {{ __('Pengaturan Akun') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 md:py-10">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8 md:space-y-6">
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-slate-950 p-6 text-white shadow-sm md:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-500 text-xl font-black uppercase">{{ substr($user->name, 0, 1) }}</div>
                        <div><span class="text-xs font-bold uppercase tracking-[.2em] text-orange-300">Profil SPARK ITH</span><h3 class="mt-1 text-2xl font-black">{{ $user->name }}</h3><p class="mt-1 text-sm text-slate-300">Kelola informasi akun dan keamanan aksesmu.</p></div>
                    </div>
                    <span class="w-fit rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-200">{{ $user->role ?? 'Pengguna' }}</span>
                </div>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            </div>

            <div class="rounded-3xl border border-rose-200 bg-white p-5 shadow-sm md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
