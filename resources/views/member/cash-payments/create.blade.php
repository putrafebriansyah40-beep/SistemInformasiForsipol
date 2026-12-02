<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-widest text-secondary-700 font-semibold">Keuangan Anggota</p>
            <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                Bayar Uang Kas
            </h1>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Info Rekening Bendahara --}}
            <div class="rounded-2xl bg-ink-950 text-white p-6 sm:p-8 border border-white/10">
                <p class="font-mono text-xs uppercase tracking-widest text-secondary-300 mb-2">Tujuan Transfer Resmi</p>
                <h2 class="text-xl font-bold font-display mb-5">Informasi Rekening Bendahara</h2>
                @if($bendahara && $bendahara->rekening_bank)
                    <div class="bg-white/[0.06] rounded-xl p-5 border border-white/15 space-y-4">
                        <div>
                            <p class="text-xs text-ink-300 uppercase tracking-wider">Bank Tujuan</p>
                            <p class="text-xl font-bold font-display mt-0.5">{{ $bendahara->nama_bank }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-ink-300 uppercase tracking-wider">Nomor Rekening</p>
                            <p class="text-2xl sm:text-3xl font-mono tracking-wider font-bold text-secondary-300 mt-0.5">{{ $bendahara->rekening_bank }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-ink-300 uppercase tracking-wider">Atas Nama</p>
                            <p class="text-base font-semibold mt-0.5">{{ $bendahara->atas_nama_bank }}</p>
                        </div>
                    </div>
                @else
                    <div class="bg-white/[0.06] rounded-xl p-5 border border-white/15">
                        <p class="text-ink-200 text-sm">Maaf, informasi rekening bendahara belum tersedia saat ini. Silakan hubungi pengurus.</p>
                    </div>
                @endif
            </div>

            {{-- Form Pembayaran --}}
            @if($bendahara && $bendahara->rekening_bank)
                <div class="operate-card rounded-2xl overflow-hidden">
                    <div class="p-6 sm:p-8">
                        @if(session('info'))
                            <div class="bg-primary-50 border border-primary-200 text-primary-900 p-4 rounded-xl mb-6 text-sm flex gap-2.5">
                                <svg class="w-5 h-5 shrink-0 text-primary-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                <span>{{ session('info') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('member.cash-payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ imagePreview: null }">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="bulan" class="block text-sm font-semibold text-ink-800">Untuk Pembayaran Bulan <span class="text-red-600">*</span></label>
                                    <select name="bulan" id="bulan" required class="mt-1.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 px-4 text-sm sm:text-base">
                                        @foreach($bulanNames as $key => $name)
                                            <option value="{{ $key }}" {{ old('bulan', now()->month) == $key ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error('bulan') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="tahun" class="block text-sm font-semibold text-ink-800">Tahun <span class="text-red-600">*</span></label>
                                    <input type="number" name="tahun" id="tahun" value="{{ old('tahun', now()->year) }}" min="2020" max="2099" required class="mt-1.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 font-mono focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 px-4 text-sm sm:text-base">
                                    @error('tahun') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="jumlah" class="block text-sm font-semibold text-ink-800">Jumlah Transfer (Rp) <span class="text-red-600">*</span></label>
                                <div class="mt-1.5 relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-ink-500 text-sm font-semibold">Rp</span>
                                    </div>
                                    <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 10000) }}" min="0" required class="block w-full pl-12 rounded-xl border-ink-300 bg-white focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 py-2.5 text-base font-mono font-semibold text-ink-950" placeholder="0">
                                </div>
                                @error('jumlah') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-ink-800 mb-2">Upload Bukti Transfer <span class="text-red-600">*</span></label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-ink-300 border-dashed rounded-xl hover:border-primary-500 transition-colors bg-ink-50 relative overflow-hidden">
                                    <div class="space-y-1.5 text-center" x-show="!imagePreview">
                                        <svg class="mx-auto h-11 w-11 text-ink-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-ink-600 justify-center">
                                            <label for="bukti_transfer" class="relative cursor-pointer rounded-md font-semibold text-primary-700 hover:text-primary-800 underline underline-offset-2 px-1">
                                                <span>Pilih gambar bukti transfer</span>
                                                <input id="bukti_transfer" name="bukti_transfer" type="file" class="sr-only" required accept="image/jpeg,image/png,image/jpg" @change="
                                                    const file = $event.target.files[0];
                                                    if (file) {
                                                        const reader = new FileReader();
                                                        reader.onload = (e) => { imagePreview = e.target.result; };
                                                        reader.readAsDataURL(file);
                                                    } else {
                                                        imagePreview = null;
                                                    }
                                                ">
                                            </label>
                                        </div>
                                        <p class="text-xs text-ink-500">PNG atau JPG maksimal 2MB</p>
                                    </div>

                                    <div x-show="imagePreview" class="relative w-full" style="display: none;">
                                        <img :src="imagePreview" class="max-h-64 mx-auto rounded-lg border border-ink-200" alt="Preview Bukti Transfer">
                                        <button type="button" @click="imagePreview = null; document.getElementById('bukti_transfer').value = '';" aria-label="Hapus pratinjau"
                                                class="absolute top-2 right-2 bg-red-600 text-white rounded-full p-1.5 hover:bg-red-700 shadow-sm transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                        <div class="text-center mt-3">
                                            <label for="bukti_transfer_change" class="cursor-pointer text-sm font-semibold text-primary-700 hover:text-primary-800">
                                                Ganti Gambar
                                                <input id="bukti_transfer_change" name="bukti_transfer_change" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg" @change="
                                                    const file = $event.target.files[0];
                                                    if (file) {
                                                        const dataTransfer = new DataTransfer();
                                                        dataTransfer.items.add(file);
                                                        document.getElementById('bukti_transfer').files = dataTransfer.files;

                                                        const reader = new FileReader();
                                                        reader.onload = (e) => { imagePreview = e.target.result; };
                                                        reader.readAsDataURL(file);
                                                    }
                                                ">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('bukti_transfer') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                            </div>

                            <div class="pt-2">
                                <x-primary-button class="w-full py-3.5 text-base">
                                    Kirim Bukti Pembayaran
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
