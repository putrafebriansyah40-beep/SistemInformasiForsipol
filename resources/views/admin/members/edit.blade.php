<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.members.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                {{ __('Edit Anggota') }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.members.update', $member) }}">
                    @csrf
                    @method('PUT')

                    <!-- Informasi Statis -->
                    <div class="mb-6 bg-ink-50 p-5 rounded-xl border border-ink-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Nama Lengkap</span>
                            <p class="font-semibold text-ink-950 mt-0.5">{{ $member->name }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">NIM</span>
                            <p class="font-mono font-medium text-ink-900 mt-0.5">{{ $member->nim ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Email</span>
                            <p class="text-ink-800 mt-0.5 truncate">{{ $member->email }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">No. WhatsApp</span>
                            <p class="font-mono text-ink-800 mt-0.5">{{ $member->no_whatsapp ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Jenis Kelamin</span>
                            <p class="font-medium text-ink-900 mt-0.5">{{ $member->jenis_kelamin === 'L' ? 'Ikhwan' : ($member->jenis_kelamin === 'P' ? 'Akhwat' : '-') }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Status Keanggotaan</span>
                            <p class="font-medium text-ink-900 mt-0.5">
                                @if($member->role === 'calon_anggota') Calon Anggota
                                @elseif($member->role === 'member') Anggota Penuh
                                @elseif($member->role === 'bendahara') Bendahara
                                @elseif($member->role === 'admin') Presidium
                                @else {{ ucfirst($member->role) }}
                                @endif
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink-500">Angkatan</span>
                            <p class="font-mono font-medium text-ink-900 mt-0.5">{{ $member->angkatan ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                        <div>
                            <x-input-label for="jabatan" :value="__('Jabatan')" />
                            <select id="jabatan" name="jabatan" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Koordinator" {{ old('jabatan', $member->jabatan) == 'Koordinator' ? 'selected' : '' }}>Koordinator</option>
                                <option value="Koordinator Akhwat" {{ old('jabatan', $member->jabatan) == 'Koordinator Akhwat' ? 'selected' : '' }}>Koordinator Akhwat</option>
                                <option value="Anggota" {{ old('jabatan', $member->jabatan) == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                            </select>
                            <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="departemen" :value="__('Departemen')" />
                            <select id="departemen" name="departemen" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                <option value="">-- Pilih Departemen --</option>
                                <option value="Departemen Keputrian" {{ old('departemen', $member->departemen) == 'Departemen Keputrian' ? 'selected' : '' }}>Departemen Keputrian</option>
                                <option value="Departemen KPSDM" {{ old('departemen', $member->departemen) == 'Departemen KPSDM' ? 'selected' : '' }}>Departemen KPSDM</option>
                                <option value="Departemen Biro Humas & Kestari" {{ old('departemen', $member->departemen) == 'Departemen Biro Humas & Kestari' ? 'selected' : '' }}>Departemen Biro Humas &amp; Kestari</option>
                                <option value="Departemen Syi'ar Islam" {{ old('departemen', $member->departemen) == "Departemen Syi'ar Islam" ? 'selected' : '' }}>Departemen Syi'ar Islam</option>
                                <option value="Departemen Multimedia" {{ old('departemen', $member->departemen) == 'Departemen Multimedia' ? 'selected' : '' }}>Departemen Multimedia</option>
                                <option value="Departemen Produksi" {{ old('departemen', $member->departemen) == 'Departemen Produksi' ? 'selected' : '' }}>Departemen Produksi</option>
                            </select>
                            <x-input-error :messages="$errors->get('departemen')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Status Kaderisasi -->
                    <div class="mb-6 bg-ink-50 p-5 rounded-xl border border-ink-200">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-ink-500 mb-3">Status Lulus Pengkaderan</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <label class="flex items-center gap-2 cursor-not-allowed opacity-80">
                                <input type="checkbox" disabled class="rounded border-ink-300 text-primary-600" {{ $member->role !== 'calon_anggota' || $member->lulus_simba ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-ink-800">SIMBA</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-not-allowed opacity-80">
                                <input type="checkbox" disabled class="rounded border-ink-300 text-primary-600" {{ $member->role !== 'calon_anggota' || $member->lulus_panda ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-ink-800">PANDA</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-not-allowed opacity-80">
                                <input type="checkbox" disabled class="rounded border-ink-300 text-primary-600" {{ $member->role !== 'calon_anggota' || $member->lulus_imt ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-ink-800">IMT</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-not-allowed opacity-80">
                                <input type="checkbox" disabled class="rounded border-ink-300 text-primary-600" {{ $member->role !== 'calon_anggota' || $member->lulus_mukhayyam ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-ink-800">Mukhayyam</span>
                            </label>
                        </div>
                        <p class="text-xs text-ink-500 mt-3">*Status kaderisasi diperbarui otomatis berdasarkan sistem presensi. Anggota Penuh otomatis tervalidasi.</p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('admin.members.index') }}" class="text-ink-600 hover:text-ink-900 text-sm font-medium transition">
                            &larr; Kembali
                        </a>
                        <x-primary-button>
                            {{ __('Simpan Perubahan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
