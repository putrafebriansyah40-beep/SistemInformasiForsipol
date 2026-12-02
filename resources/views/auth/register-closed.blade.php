<x-guest-layout>
    <div class="text-center py-4">
        <div class="mb-4 inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-red-50 border border-red-200 text-red-700">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold font-display text-ink-950 mb-2">Mohon Maaf, Pendaftaran Ditutup</h1>

        <p class="text-sm text-ink-600 leading-relaxed mb-7">
            Saat ini kami tidak menerima pendaftaran anggota baru. Terima kasih atas antusiasme Anda untuk bergabung dengan FORSIPOL. Silakan pantau terus informasi selanjutnya.
        </p>

        <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-primary-600 border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 transition-colors shadow-2xs">
            Kembali ke Halaman Login
        </a>
    </div>
</x-guest-layout>
