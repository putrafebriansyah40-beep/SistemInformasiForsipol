<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Kehadiran</p>
            <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                Presensi Kegiatan &amp; Rapat
            </h1>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="px-6 py-6 border-b border-ink-200 bg-ink-50/70 text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-primary-100 text-primary-700 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h2 class="text-xl font-bold font-display text-ink-950">Catat Kehadiran Anda</h2>
                    <p class="text-sm text-ink-600 mt-1 max-w-sm mx-auto">Masukkan kode presensi yang diberikan oleh panitia atau pengurus saat kegiatan berlangsung.</p>
                </div>

                <div class="p-6 sm:p-8">
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 p-4 mb-6 rounded-xl text-sm flex items-start gap-3">
                            <svg class="h-5 w-5 text-green-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="bg-primary-50 border border-primary-200 text-primary-900 p-4 mb-6 rounded-xl text-sm flex items-start gap-3">
                            <svg class="h-5 w-5 text-primary-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            <p>{{ session('info') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-6 rounded-xl text-sm flex items-start gap-3">
                            <svg class="h-5 w-5 text-red-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('member.attendances.store') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label for="kode_absen" class="block text-sm font-semibold text-ink-800 text-center mb-2">Kode Presensi</label>
                            <input type="text" name="kode_absen" id="kode_absen" required autofocus
                                   class="block w-full text-center font-mono text-3xl font-bold tracking-[0.25em] rounded-xl border-ink-300 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-4 bg-ink-50 text-ink-950 uppercase"
                                   placeholder="XXXXXX" autocomplete="off">
                            @error('kode_absen')
                                <p class="mt-2 text-sm text-red-700 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-primary-button class="w-full py-3.5 text-base">
                            Submit Kehadiran
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
