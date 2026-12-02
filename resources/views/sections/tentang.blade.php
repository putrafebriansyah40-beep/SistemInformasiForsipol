@php
    try {
        $activeMemberCount = \App\Models\User::count();
    } catch (\Throwable $e) {
        $activeMemberCount = 0;
    }
@endphp

<!-- Chapter 01: Tentang Kami (Split Sticky Editorial) -->
<section id="tentang" data-sc-act="tentang" class="relative py-20 sm:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start sc-track">

            <!-- Left Sticky Chapter Lead -->
            <div class="lg:col-span-5 sc-pin sc-pin--sticky">
                <div data-sc-cue="0">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-primary-700 mb-3">
                        01 / Identitas Organisasi
                    </p>
                    <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold font-display text-ink-950 leading-tight mb-5">
                        Mengenal <span class="text-primary-700">FORSIPOL</span>
                    </h2>
                    <p class="text-ink-600 text-base leading-relaxed max-w-[44ch] mb-8">
                        Berdiri mendampingi generasi mahasiswa Politeknik Negeri Padang dalam ilmu, amal, dan ukhuwah Islamiyah.
                    </p>
                </div>

                <!-- Architectural Organization Card -->
                <div data-sc-cue="0.12" class="rounded-2xl bg-ink-50 border border-ink-200 p-6">
                    <div class="flex items-center gap-4 pb-5 mb-5 border-b border-ink-200">
                        <img src="{{ asset('images/logo-forsipol.png') }}" alt="Logo FORSIPOL" class="w-16 h-16 object-contain shrink-0">
                        <div>
                            <h3 class="font-display font-bold text-lg text-ink-900">FORSIPOL - KM - PNP</h3>
                            <p class="text-xs text-ink-600 mt-0.5">Forum Studi Islam Politeknik Negeri Padang</p>
                        </div>
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-ink-500">Status</dt>
                            <dd class="font-semibold text-ink-900 text-right">UKM Kerohanian Islam</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-ink-500">Naungan</dt>
                            <dd class="font-semibold text-ink-900 text-right">KM Politeknik Negeri Padang</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-ink-500">Berdiri Sejak</dt>
                            <dd class="font-mono font-semibold text-secondary-700 text-right">1998</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Right Narrative & Four Pillars -->
            <div class="lg:col-span-7 space-y-10">
                <div data-sc-cue="0.08" class="space-y-5">
                    <h3 class="text-2xl sm:text-3xl font-bold font-display text-ink-950 leading-snug">
                        Wadah Pembinaan <span class="text-primary-700">Keislaman</span> Mahasiswa Vokasi
                    </h3>
                    <p class="text-ink-700 text-base sm:text-lg leading-relaxed max-w-[65ch]">
                        <strong class="text-ink-950 font-semibold">FORSIPOL (Forum Studi Islam Politeknik)</strong> adalah Unit Kegiatan Mahasiswa (UKM) yang bergerak di bidang kerohanian Islam di bawah naungan Keluarga Mahasiswa (KM) Politeknik Negeri Padang.
                    </p>
                    <p class="text-ink-600 text-base leading-relaxed max-w-[65ch]">
                        Sebagai organisasi kemahasiswaan, FORSIPOL menjadi ruang tumbuh bagi mahasiswa muslim PNP untuk mendalami ilmu agama, membentuk karakter Islami, serta mempererat ukhuwah Islamiyah. Dalam menjalankan programnya, FORSIPOL berkoordinasi dengan BEM KM-PNP dan dibina langsung oleh bagian Kemahasiswaan Politeknik Negeri Padang.
                    </p>
                </div>

                <!-- 4 Pillars (Clean architectural grid without nested-glass clutter) -->
                <div class="pt-6 border-t border-ink-200">
                    <p class="font-mono text-xs uppercase tracking-widest text-ink-500 mb-5">Empat Pilar Pembinaan</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div data-sc-cue="0.1" data-sc-spotlight class="rounded-2xl border border-ink-200 bg-ink-50/70 p-5 hover:border-primary-300 transition-colors">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-display font-bold text-ink-900 text-base">Kajian Islami</h4>
                                    <p class="text-ink-600 text-sm mt-1">Halaqah dan pendalaman ilmu syar'i secara rutin &amp; terstruktur.</p>
                                </div>
                            </div>
                        </div>

                        <div data-sc-cue="0.16" data-sc-spotlight class="rounded-2xl border border-ink-200 bg-ink-50/70 p-5 hover:border-secondary-300 transition-colors">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-100 text-secondary-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-display font-bold text-ink-900 text-base">Ukhuwah</h4>
                                    <p class="text-ink-600 text-sm mt-1">Merajut persaudaraan erat antar mahasiswa muslim lintas jurusan.</p>
                                </div>
                            </div>
                        </div>

                        <div data-sc-cue="0.22" data-sc-spotlight class="rounded-2xl border border-ink-200 bg-ink-50/70 p-5 hover:border-primary-300 transition-colors">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-display font-bold text-ink-900 text-base">Dakwah Kampus</h4>
                                    <p class="text-ink-600 text-sm mt-1">Menghadirkan syiar kebaikan yang ramah, moderat, dan solutif.</p>
                                </div>
                            </div>
                        </div>

                        <div data-sc-cue="0.28" data-sc-spotlight class="rounded-2xl border border-ink-200 bg-ink-50/70 p-5 hover:border-secondary-300 transition-colors">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-100 text-secondary-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-display font-bold text-ink-900 text-base">Bakti Sosial</h4>
                                    <p class="text-ink-600 text-sm mt-1">Aksi kepedulian nyata dan pengabdian bagi masyarakat sekitar.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Contrast Stats Band -->
<section id="stats" class="relative py-14 sm:py-16 bg-ink-950 text-white border-y border-white/10 overflow-x-clip">
    <div class="absolute inset-0 lattice-pattern-dark pointer-events-none" aria-hidden="true"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x lg:divide-white/15">
            <div class="lg:px-8 text-center lg:text-left" data-sc-cue="0">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold font-display text-white tabular-nums">
                    <span class="counter" data-target="{{ $activeMemberCount }}" data-suffix="">0</span>
                </div>
                <p class="text-ink-300 text-sm mt-2">Anggota Terdaftar</p>
            </div>
            <div class="lg:px-8 text-center lg:text-left" data-sc-cue="0.08">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold font-display text-secondary-300 tabular-nums">
                    <span class="counter" data-target="50" data-suffix="+">0</span>
                </div>
                <p class="text-ink-300 text-sm mt-2">Kegiatan / Tahun</p>
            </div>
            <div class="lg:px-8 text-center lg:text-left" data-sc-cue="0.16">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold font-display text-white tabular-nums">
                    <span class="counter" data-target="{{ date('Y') - 1998 }}" data-suffix=" Thn">0</span>
                </div>
                <p class="text-ink-300 text-sm mt-2">Mengabdi Sejak 1998</p>
            </div>
            <div class="lg:px-8 text-center lg:text-left" data-sc-cue="0.24">
                <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold font-display text-primary-300 tabular-nums">
                    <span class="counter" data-target="6" data-suffix="">0</span>
                </div>
                <p class="text-ink-300 text-sm mt-2">Unit Kepengurusan</p>
            </div>
        </div>
    </div>
</section>
