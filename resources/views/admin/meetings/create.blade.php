<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.meetings.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                Jadwalkan Rapat Baru
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <form action="{{ route('admin.meetings.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <x-input-label for="nama_rapat" :value="__('Nama/Topik Rapat *')" />
                        <x-text-input id="nama_rapat" class="block mt-1.5 w-full" type="text" name="nama_rapat" :value="old('nama_rapat')" required autofocus />
                        <x-input-error :messages="$errors->get('nama_rapat')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <x-input-label for="waktu_rapat" :value="__('Waktu Rapat *')" />
                            <x-text-input id="waktu_rapat" class="block mt-1.5 w-full font-mono" type="datetime-local" name="waktu_rapat" :value="old('waktu_rapat')" required />
                            <x-input-error :messages="$errors->get('waktu_rapat')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="lokasi" :value="__('Lokasi')" />
                            <x-text-input id="lokasi" class="block mt-1.5 w-full" type="text" name="lokasi" :value="old('lokasi')" placeholder="Contoh: Sekretariat / Link Zoom" />
                            <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="agenda" :value="__('Agenda / Catatan Tambahan')" />
                        <textarea id="agenda" name="agenda" rows="4" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base" placeholder="Detail poin-poin yang akan dibahas...">{{ old('agenda') }}</textarea>
                        <x-input-error :messages="$errors->get('agenda')" class="mt-2" />

                        <p class="text-xs text-secondary-800 mt-2.5 flex items-center gap-2 font-medium bg-secondary-50 px-3.5 py-2.5 rounded-xl border border-secondary-200">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Kode Presensi akan digenerate otomatis secara acak (6 karakter) setelah disimpan.
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('admin.meetings.index') }}" class="text-ink-600 hover:text-ink-900 text-sm font-medium transition">
                            &larr; Batal
                        </a>
                        <x-primary-button>
                            {{ __('Jadwalkan Rapat') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
