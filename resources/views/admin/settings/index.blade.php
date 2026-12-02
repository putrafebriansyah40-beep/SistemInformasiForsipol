<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Presidium</p>
            <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                {{ __('Pengaturan Sistem') }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 p-4 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-700 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h3 class="text-sm font-semibold text-green-900">Berhasil disimpan</h3>
                        <p class="mt-0.5 text-sm text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-ink-200 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold font-display text-ink-950">Pengaturan Calon Anggota (Open Recruitment)</h2>
                        <p class="text-xs text-ink-500">Kelola akses pendaftaran anggota baru dan tautan grup WhatsApp.</p>
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-2xl">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <div x-data="{ on: {{ old('registration_open', $registration_open ?? '1') == '1' ? 'true' : 'false' }} }"
                                 class="flex items-center cursor-pointer select-none"
                                 @click="on = !on">

                                <input type="hidden" name="registration_open" x-bind:value="on ? '1' : '0'">

                                <button type="button" role="switch" :aria-checked="on.toString()"
                                        class="relative rounded-full transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary-600/30"
                                        x-bind:style="`width: 48px; height: 26px; background-color: ${on ? '#0284c7' : '#cbd5e1'};`">
                                    <span class="block bg-white rounded-full transition-transform duration-200 shadow-xs"
                                          x-bind:style="`width: 20px; height: 20px; margin-left: 3px; transform: ${on ? 'translateX(22px)' : 'translateX(0)'};`">
                                    </span>
                                </button>

                                <span class="ml-3 text-sm font-semibold text-ink-900">Buka Form Pendaftaran (Open Recruitment)</span>
                            </div>
                            <p class="mt-2 text-sm text-ink-600">Jika dinonaktifkan, calon anggota tidak akan bisa mengakses halaman pendaftaran (register).</p>
                        </div>

                        <div class="mb-6">
                            <label for="whatsapp_group_link" class="block text-sm font-semibold text-ink-800 mb-1.5">
                                Link Grup WhatsApp (Untuk Calon Anggota Baru)
                            </label>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-ink-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 3.825 0 6.938 3.112 6.938 6.937 0 3.824-3.113 6.938-6.938 6.938z"/></svg>
                                </div>
                                <input type="url" name="whatsapp_group_link" id="whatsapp_group_link"
                                    value="{{ old('whatsapp_group_link', $whatsapp_link) }}"
                                    class="pl-11 py-2.5 block w-full rounded-xl border-ink-300 bg-white text-ink-900 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 text-sm sm:text-base transition"
                                    placeholder="Contoh: https://chat.whatsapp.com/xxx">
                            </div>

                            @error('whatsapp_group_link')
                                <p class="mt-2 text-sm text-red-700 font-medium">{{ $message }}</p>
                            @enderror

                            <p class="mt-3 text-sm text-ink-600 flex items-start gap-2 bg-ink-50 p-3.5 rounded-xl border border-ink-200">
                                <svg class="w-5 h-5 text-ink-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Link ini akan ditampilkan secara otomatis di dasbor pengguna berstatus <strong>Calon Anggota</strong> untuk memandu mereka masuk ke grup.</span>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-ink-200 flex items-center justify-end">
                            <x-primary-button>
                                <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Simpan Pengaturan
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
