<x-guest-layout>
    <div class="pb-5 mb-5 border-b border-ink-200">
        <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold mb-1">Verifikasi Akun</p>
        <h1 class="text-2xl font-bold font-display text-ink-950">Masukkan Kode OTP</h1>
        <p class="mt-1.5 text-sm text-ink-600 leading-relaxed">
            {{ __('Kami telah mengirimkan 6 digit kode OTP ke nomor WhatsApp Anda. Masukkan kode tersebut di bawah ini untuk memverifikasi akun Anda.') }}
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-800 bg-green-50 border border-green-200 p-3.5 rounded-xl">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 font-medium text-sm text-red-800 bg-red-50 border border-red-200 p-3.5 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('otp.verify.post') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="otp" :value="__('Kode OTP')" />
            <x-text-input id="otp" class="block mt-1.5 w-full font-mono tracking-[0.4em] text-center text-2xl font-bold py-3.5" type="text" name="otp" required autofocus maxlength="6" placeholder="000000" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3 text-base">
            {{ __('Verifikasi OTP') }}
        </x-primary-button>
    </form>

    <div class="mt-7 pt-5 border-t border-ink-200 text-center">
        <p class="text-sm text-ink-600 mb-3">Tidak menerima pesan WhatsApp?</p>
        <form method="POST" action="{{ route('otp.resend') }}">
            @csrf
            <button type="submit" class="text-sm text-primary-700 hover:text-primary-800 font-semibold underline underline-offset-2">
                {{ __('Kirim Ulang Kode OTP') }}
            </button>
        </form>
    </div>
</x-guest-layout>
