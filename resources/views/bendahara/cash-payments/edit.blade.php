<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('bendahara.cash-payments.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                {{ __('Edit Pembayaran Kas') }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <div class="bg-ink-50 rounded-xl px-5 py-4 border border-ink-200 mb-6 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink-500">Anggota</p>
                        <p class="font-semibold text-ink-950 text-base mt-0.5">{{ $cashPayment->user->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink-500">Periode</p>
                        <p class="font-semibold text-primary-700 mt-0.5">{{ $cashPayment->nama_bulan }} {{ $cashPayment->tahun }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('bendahara.cash-payments.update', $cashPayment) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <x-input-label for="jumlah" :value="__('Jumlah (Rp) *')" />
                        <x-text-input id="jumlah" class="block mt-1.5 w-full font-mono" type="number" name="jumlah" :value="old('jumlah', $cashPayment->jumlah)" min="0" required />
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="status" :value="__('Status *')" />
                        <select name="status" id="status" required
                                class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                            <option value="Lunas" {{ old('status', $cashPayment->status) === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Belum Lunas" {{ old('status', $cashPayment->status) === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="tanggal_bayar" :value="__('Tanggal Bayar')" />
                        <x-text-input id="tanggal_bayar" class="block mt-1.5 w-full font-mono" type="date" name="tanggal_bayar" :value="old('tanggal_bayar', $cashPayment->tanggal_bayar ? $cashPayment->tanggal_bayar->format('Y-m-d') : '')" />
                        <x-input-error :messages="$errors->get('tanggal_bayar')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="keterangan" :value="__('Keterangan')" />
                        <textarea id="keterangan" name="keterangan" rows="3"
                                  class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base"
                                  placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $cashPayment->keterangan) }}</textarea>
                        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('bendahara.cash-payments.index') }}" class="text-sm font-medium text-ink-600 hover:text-ink-900 transition">
                            &larr; Batal
                        </a>
                        <x-primary-button>
                            {{ __('Perbarui Data') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
