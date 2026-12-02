<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.members.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                {{ __('Tambah Anggota') }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="operate-card rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.members.store') }}">
                    @csrf

                    <div class="mb-5">
                        <x-input-label for="name" :value="__('Nama Lengkap')" />
                        <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="nim" :value="__('Nomor Induk Mahasiswa (NIM)')" />
                        <x-text-input id="nim" class="block mt-1.5 w-full font-mono" type="text" name="nim" :value="old('nim')" />
                        <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="no_whatsapp" :value="__('No. WhatsApp')" />
                        <x-text-input id="no_whatsapp" class="block mt-1.5 w-full font-mono" type="text" name="no_whatsapp" :value="old('no_whatsapp')" />
                        <x-input-error :messages="$errors->get('no_whatsapp')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                            <select id="jenis_kelamin" name="jenis_kelamin" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Ikhwan</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Akhwat</option>
                            </select>
                            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="angkatan" :value="__('Angkatan')" />
                            <x-text-input id="angkatan" class="block mt-1.5 w-full font-mono" type="text" name="angkatan" :value="old('angkatan')" />
                            <x-input-error :messages="$errors->get('angkatan')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                        <div>
                            <x-input-label for="jabatan" :value="__('Jabatan')" />
                            <select id="jabatan" name="jabatan" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Koordinator" {{ old('jabatan') == 'Koordinator' ? 'selected' : '' }}>Koordinator</option>
                                <option value="Koordinator Akhwat" {{ old('jabatan') == 'Koordinator Akhwat' ? 'selected' : '' }}>Koordinator Akhwat</option>
                                <option value="Anggota" {{ old('jabatan') == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                            </select>
                            <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="departemen" :value="__('Departemen')" />
                            <select id="departemen" name="departemen" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition px-4 py-2.5 text-sm sm:text-base">
                                <option value="">-- Pilih Departemen --</option>
                                <option value="Departemen Keputrian" {{ old('departemen') == 'Departemen Keputrian' ? 'selected' : '' }}>Departemen Keputrian</option>
                                <option value="Departemen KPSDM" {{ old('departemen') == 'Departemen KPSDM' ? 'selected' : '' }}>Departemen KPSDM</option>
                                <option value="Departemen Biro Humas & Kestari" {{ old('departemen') == 'Departemen Biro Humas & Kestari' ? 'selected' : '' }}>Departemen Biro Humas &amp; Kestari</option>
                                <option value="Departemen Syi'ar Islam" {{ old('departemen') == "Departemen Syi'ar Islam" ? 'selected' : '' }}>Departemen Syi'ar Islam</option>
                                <option value="Departemen Multimedia" {{ old('departemen') == 'Departemen Multimedia' ? 'selected' : '' }}>Departemen Multimedia</option>
                                <option value="Departemen Produksi" {{ old('departemen') == 'Departemen Produksi' ? 'selected' : '' }}>Departemen Produksi</option>
                            </select>
                            <x-input-error :messages="$errors->get('departemen')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                            <x-text-input id="password_confirmation" class="block mt-1.5 w-full" type="password" name="password_confirmation" required />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-ink-200">
                        <a href="{{ route('admin.members.index') }}" class="text-ink-600 hover:text-ink-900 text-sm font-medium transition">
                            &larr; Kembali
                        </a>
                        <x-primary-button>
                            {{ __('Tambah Anggota') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
