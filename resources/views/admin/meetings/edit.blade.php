<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.meetings.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                Edit Jadwal Rapat
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <form action="{{ route('admin.meetings.update', $meeting) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5 bg-ink-50 p-4 rounded-xl border border-ink-200">
                        <label class="block text-xs font-semibold text-ink-500 uppercase tracking-wider">Kode Presensi (Tidak dapat diubah)</label>
                        <p class="mt-1 text-2xl font-mono font-bold tracking-widest text-primary-700">{{ $meeting->kode_absen }}</p>
                    </div>

                    <div class="mb-5">
                        <x-input-label for="nama_rapat" :value="__('Nama/Topik Rapat *')" />
                        <x-text-input id="nama_rapat" class="block mt-1.5 w-full" type="text" name="nama_rapat" :value="old('nama_rapat', $meeting->nama_rapat)" required autofocus />
                        <x-input-error :messages="$errors->get('nama_rapat')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <x-input-label for="waktu_rapat" :value="__('Waktu Rapat *')" />
                            <x-text-input id="waktu_rapat" class="block mt-1.5 w-full font-mono" type="datetime-local" name="waktu_rapat"
                                        value="{{ old('waktu_rapat', $meeting->waktu_rapat ? \Carbon\Carbon::parse($meeting->waktu_rapat)->format('Y-m-d\TH:i') : '') }}" required />
                            <x-input-error :messages="$errors->get('waktu_rapat')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="lokasi" :value="__('Lokasi')" />
                            <x-text-input id="lokasi" class="block mt-1.5 w-full" type="text" name="lokasi" :value="old('lokasi', $meeting->lokasi)" placeholder="Contoh: Sekretariat / Link Zoom" />
                            <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="agenda" :value="__('Agenda / Catatan Tambahan')" />
                        <textarea id="agenda" name="agenda" rows="4" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base" placeholder="Detail poin-poin yang akan dibahas...">{{ old('agenda', $meeting->agenda) }}</textarea>
                        <x-input-error :messages="$errors->get('agenda')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('admin.meetings.index') }}" class="text-ink-600 hover:text-ink-900 text-sm font-medium transition">
                            &larr; Batal
                        </a>
                        <x-primary-button>
                            {{ __('Perbarui Rapat') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
