<x-guest-layout>
    @php
        $wa = old('whatsapp');
        $wa = $wa ? preg_replace('/^(\+62|62|0)/', '', $wa) : '';
    @endphp

    <div class="pb-5 mb-6 border-b border-ink-200">
        <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold mb-1">Open Recruitment</p>
        <h1 class="text-2xl font-bold font-display text-ink-950">Pendaftaran Calon Anggota</h1>
        <p class="text-sm text-ink-600 mt-1">Lengkapi data diri Anda dengan benar untuk verifikasi WhatsApp OTP.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{
        name: '{{ old('name') }}',
        nim: '{{ old('nim') }}',
        jenis_kelamin: '{{ old('jenis_kelamin') }}',
        jurusan: '{{ old('jurusan') }}',
        program_studi: '{{ old('program_studi') }}',
        email: '{{ old('email') }}',
        whatsapp: '{{ $wa }}',
        password: '',
        password_confirmation: '',

        programStudiList: {
            'Teknik Sipil': ['D3 Teknik Sipil', 'D4 Manajemen Rekayasa Konstruksi', 'D4 Perancangan Jalan dan Jembatan', 'D4 Perancangan Irigasi dan Rawa'],
            'Teknik Mesin': ['D3 Teknik Mesin', 'D3 Teknik Alat Berat', 'D4 Teknik Manufaktur', 'D4 Rekayasa Perancangan Mekanik'],
            'Teknik Elektro': ['D3 Teknik Elektronika', 'D3 Teknik Listrik', 'D3 Teknik Telekomunikasi', 'D4 Teknik Elektronika Industri', 'D4 Teknik Telekomunikasi', 'D4 Teknologi Rekayasa Instalasi Listrik'],
            'Teknologi Informasi': ['D3 Teknik Komputer', 'D3 Manajemen Informatika', 'D4 Teknologi Rekayasa Perangkat Lunak', 'D4 Animasi'],
            'Akuntansi': ['D3 Akuntansi', 'D4 Akuntansi'],
            'Administrasi Niaga': ['D3 Administrasi Bisnis', 'D3 Usaha Perjalanan Wisata', 'D4 Bisnis Digital', 'D4 Logistik Perdagangan Internasional', 'D4 Destinasi Pariwisata'],
            'Bahasa Inggris': ['D3 Bahasa Inggris', 'D4 Bahasa Inggris untuk Komunikasi Bisnis dan Profesional']
        },
        get currentProgramStudi() {
            return this.jurusan ? this.programStudiList[this.jurusan] : [];
        },
        get isFormValid() {
            return this.name !== '' && this.nim !== '' && this.jenis_kelamin !== '' &&
                   this.jurusan !== '' && this.program_studi !== '' && this.email !== '' &&
                   this.whatsapp !== '' && this.password !== '' && this.password_confirmation !== '' &&
                   this.password === this.password_confirmation;
        }
    }">
        @csrf

        <!-- Calm Completion Checklist -->
        <div class="mb-6 p-4 text-sm rounded-2xl border transition-colors duration-200"
             :class="isFormValid ? 'bg-green-50 border-green-300 text-green-900' : 'bg-ink-50 border-ink-200 text-ink-800'">
            <div class="flex items-center gap-2.5 mb-3">
                <svg x-show="isFormValid" class="w-5 h-5 text-green-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <svg x-show="!isFormValid" class="w-5 h-5 text-primary-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span class="font-semibold text-sm" x-text="isFormValid ? 'Semua kolom wajib telah lengkap dan siap dikirim.' : 'Kelengkapan Formulir Wajib'"></span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                <template x-for="field in [
                    { key: name, label: 'Nama Lengkap' },
                    { key: nim, label: 'NIM' },
                    { key: jenis_kelamin, label: 'Jenis Kelamin' },
                    { key: jurusan, label: 'Jurusan' },
                    { key: program_studi, label: 'Program Studi' },
                    { key: email, label: 'Email' },
                    { key: whatsapp, label: 'WhatsApp' },
                    { key: password, label: 'Password' },
                    { key: password_confirmation, label: 'Konfirmasi' }
                ]">
                    <div class="flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0"
                              :class="(field.key !== '' && (field.label !== 'Konfirmasi' || password === password_confirmation)) ? 'bg-green-100 text-green-700' : 'bg-ink-200 text-ink-500'">
                            <svg x-show="field.key !== '' && (field.label !== 'Konfirmasi' || password === password_confirmation)" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span x-show="field.key === '' || (field.label === 'Konfirmasi' && password !== password_confirmation)" class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        </span>
                        <span :class="(field.key !== '' && (field.label !== 'Konfirmasi' || password === password_confirmation)) ? 'text-green-800 font-semibold' : 'text-ink-600'" x-text="field.label"></span>
                    </div>
                </template>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" x-model="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- NIM -->
                <div>
                    <x-input-label for="nim" :value="__('NIM')" />
                    <x-text-input id="nim" class="block mt-1.5 w-full font-mono" type="text" name="nim" :value="old('nim')" required x-model="nim" />
                    <x-input-error :messages="$errors->get('nim')" class="mt-1.5" />
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                    <select id="jenis_kelamin" name="jenis_kelamin" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition-colors duration-150 px-4 py-2.5 text-sm sm:text-base" required x-model="jenis_kelamin">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Ikhwan</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Akhwat</option>
                    </select>
                    <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Jurusan -->
                <div>
                    <x-input-label for="jurusan" :value="__('Jurusan')" />
                    <select id="jurusan" name="jurusan" x-model="jurusan" @change="program_studi = ''" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition-colors duration-150 px-4 py-2.5 text-sm sm:text-base" required>
                        <option value="">Pilih Jurusan</option>
                        <template x-for="(prodi, jur) in programStudiList" :key="jur">
                            <option :value="jur" x-text="jur" :selected="jur === '{{ old('jurusan') }}'"></option>
                        </template>
                    </select>
                    <x-input-error :messages="$errors->get('jurusan')" class="mt-1.5" />
                </div>

                <!-- Program Studi -->
                <div>
                    <x-input-label for="program_studi" :value="__('Program Studi')" />
                    <select id="program_studi" name="program_studi" x-model="program_studi" class="block mt-1.5 w-full border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition-colors duration-150 px-4 py-2.5 text-sm sm:text-base" required>
                        <option value="">Pilih Program Studi</option>
                        <template x-for="prodi in currentProgramStudi" :key="prodi">
                            <option :value="prodi" x-text="prodi" :selected="prodi === '{{ old('program_studi') }}'"></option>
                        </template>
                    </select>
                    <x-input-error :messages="$errors->get('program_studi')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" x-model="email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- WhatsApp Number -->
                <div>
                    <x-input-label for="whatsapp_visible" :value="__('Nomor WhatsApp')" />
                    <div class="mt-1.5 flex rounded-xl shadow-2xs">
                        <span class="inline-flex items-center px-3.5 rounded-l-xl border border-r-0 border-ink-300 bg-ink-100 text-ink-700 font-mono font-medium text-sm">
                            +62
                        </span>
                        <input type="hidden" name="whatsapp" x-bind:value="whatsapp ? '62' + whatsapp.replace(/^0+/, '') : ''" />
                        <input id="whatsapp_visible" class="flex-1 block w-full min-w-0 rounded-none rounded-r-xl border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 transition-colors duration-150 px-3.5 py-2.5 text-sm sm:text-base font-mono" type="text" placeholder="81234567890" x-model="whatsapp" />
                    </div>
                    <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1.5 w-full"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" x-model="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1.5 w-full"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" x-model="password_confirmation" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between mt-7 pt-5 border-t border-ink-200 gap-4">
            <a class="text-sm text-center sm:text-left font-medium text-primary-700 hover:text-primary-800 transition-colors focus:outline-none focus:underline" href="{{ route('login') }}">
                {{ __('Sudah punya akun? Log in') }}
            </a>

            <x-primary-button class="w-full sm:w-auto px-6 py-3" x-bind:disabled="!isFormValid" x-bind:class="{'opacity-50 cursor-not-allowed bg-ink-400 hover:bg-ink-400': !isFormValid}">
                {{ __('Daftar (Register)') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
