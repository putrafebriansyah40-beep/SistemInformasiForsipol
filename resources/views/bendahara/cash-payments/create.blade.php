<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('bendahara.cash-payments.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                {{ __('Catat Pembayaran Kas') }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('bendahara.cash-payments.store') }}">
                    @csrf

                    <div class="mb-5">
                        <x-input-label for="user_id" :value="__('Anggota *')" />
                        <select name="user_id" id="user_id" required
                                class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                            <option value="">— Pilih Anggota —</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('user_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->departemen ?? 'Belum ada departemen' }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <x-input-label for="bulan" :value="__('Bulan *')" />
                            <select name="bulan" id="bulan" required
                                    class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                @foreach($bulanNames as $key => $name)
                                    <option value="{{ $key }}" {{ old('bulan', now()->month) == $key ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('bulan')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="tahun" :value="__('Tahun *')" />
                            <x-text-input id="tahun" class="block mt-1.5 w-full font-mono" type="number" name="tahun" :value="old('tahun', now()->year)" min="2020" max="2099" required />
                            <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-5">
                        <x-input-label for="jumlah" :value="__('Jumlah (Rp) *')" />
                        <x-text-input id="jumlah" class="block mt-1.5 w-full font-mono" type="number" name="jumlah" :value="old('jumlah', 10000)" min="0" required />
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="status" :value="__('Status *')" />
                        <select name="status" id="status" required
                                class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                            <option value="Lunas" {{ old('status') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Belum Lunas" {{ old('status') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="tanggal_bayar" :value="__('Tanggal Bayar')" />
                        <x-text-input id="tanggal_bayar" class="block mt-1.5 w-full font-mono" type="date" name="tanggal_bayar" :value="old('tanggal_bayar', now()->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('tanggal_bayar')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="keterangan" :value="__('Keterangan')" />
                        <textarea id="keterangan" name="keterangan" rows="3"
                                  class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base"
                                  placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('bendahara.cash-payments.index') }}" class="text-sm font-medium text-ink-600 hover:text-ink-900 transition">
                            &larr; Batal
                        </a>
                        <x-primary-button>
                            {{ __('Simpan Pembayaran') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
