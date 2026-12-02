<x-guest-layout>
    <!-- Header Login -->
    <div class="text-center pb-6 mb-6 border-b border-ink-200">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/logo-forsipol.png') }}" alt="Logo FORSIPOL" class="h-14 w-auto object-contain">
        </div>
        <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold mb-1">Sistem Informasi FORSIPOL</p>
        <h1 class="text-2xl font-bold font-display text-ink-950">Masuk ke Portal Anggota</h1>
        <p class="text-sm text-ink-600 mt-1.5">Gunakan NIM dan password akun FORSIPOL KM PNP Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- NIM -->
        <div>
            <x-input-label for="nim" :value="__('Nomor Induk Mahasiswa (NIM)')" />
            <x-text-input id="nim" class="block mt-1.5 w-full font-mono" type="text" name="nim" :value="old('nim')" required autofocus autocomplete="username" placeholder="Contoh: 2311081001" />
            <x-input-error :messages="$errors->get('nim')" class="mt-2" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative mt-1.5">
                <x-text-input id="password" class="block w-full pr-12"
                                x-bind:type="show ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password" />

                <button type="button" @click="show = !show" aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-ink-400 hover:text-primary-700 focus:outline-none transition-colors">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" x-cloak class="h-5 w-5" style="display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-ink-300 text-primary-600 focus:ring-primary-600" name="remember">
                <span class="ms-2 text-sm text-ink-700">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-primary-700 hover:text-primary-800 transition-colors focus:outline-none focus:underline" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3">
                {{ __('Masuk (Log In)') }}
            </x-primary-button>
        </div>

        <p class="text-center text-xs text-ink-600 pt-2">
            Belum terdaftar sebagai anggota?
            <a href="{{ route('register') }}" class="font-semibold text-primary-700 hover:text-primary-800 underline underline-offset-2">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
