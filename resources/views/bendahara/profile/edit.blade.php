<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Bendahara</p>
            <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                Pengaturan Rekening Bendahara
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="p-6 sm:p-8">
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-6 text-sm flex gap-2.5">
                            <svg class="w-5 h-5 shrink-0 text-green-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="pb-5 mb-6 border-b border-ink-200">
                        <h2 class="text-lg font-bold font-display text-ink-950">Informasi Bank</h2>
                        <p class="text-sm text-ink-600 mt-1">Masukkan data rekening yang digunakan untuk menerima pembayaran uang kas dari anggota.</p>
                    </div>

                    <form method="POST" action="{{ route('bendahara.profile.update') }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="nama_bank" class="block text-sm font-semibold text-ink-800">Nama Bank <span class="text-red-600">*</span></label>
                            <input type="text" name="nama_bank" id="nama_bank" value="{{ old('nama_bank', $user->nama_bank) }}" required placeholder="Contoh: Bank Syariah Indonesia (BSI)"
                                   class="mt-1.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 px-4 text-sm sm:text-base">
                            @error('nama_bank') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="rekening_bank" class="block text-sm font-semibold text-ink-800">Nomor Rekening <span class="text-red-600">*</span></label>
                            <input type="text" name="rekening_bank" id="rekening_bank" value="{{ old('rekening_bank', $user->rekening_bank) }}" required placeholder="Contoh: 1234567890"
                                   class="mt-1.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 font-mono focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 px-4 text-sm sm:text-base">
                            @error('rekening_bank') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="atas_nama_bank" class="block text-sm font-semibold text-ink-800">Atas Nama <span class="text-red-600">*</span></label>
                            <input type="text" name="atas_nama_bank" id="atas_nama_bank" value="{{ old('atas_nama_bank', $user->atas_nama_bank) }}" required placeholder="Contoh: Fulan bin Fulan"
                                   class="mt-1.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 px-4 text-sm sm:text-base">
                            @error('atas_nama_bank') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-4 border-t border-ink-200 flex items-center justify-end">
                            <x-primary-button>
                                Simpan Pengaturan
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
