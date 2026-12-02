<!-- Hero Section: Multi-Plane Dimensional Stage (Scroll-Craft Hero Depth) -->
<section id="hero" data-sc-act="hero" class="relative min-h-[92vh] flex items-center pt-28 pb-16 sm:pt-32 sm:pb-20 overflow-x-clip border-b border-ink-200">

    <!-- Plane 1: Architectural Backdrop & Geometric Lattice -->
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-50/70 via-ink-50 to-ink-50"></div>
        <div class="absolute inset-0 lattice-pattern" data-sc-depth="-0.14"></div>
        <div class="hidden lg:block absolute top-0 right-1/3 w-px h-full bg-ink-200/60"></div>
        <div class="hidden lg:block absolute top-2/3 left-0 w-full h-px bg-ink-200/50"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <!-- Plane 2: Editorial Typography & Direct CTA -->
            <div class="lg:col-span-7 text-left">
                <div data-sc-cue="0" class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white border border-ink-200 text-xs font-semibold text-primary-800 tracking-wide mb-6 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-secondary-500"></span>
                    <span>UKM Kerohanian Islam · Politeknik Negeri Padang</span>
                </div>

                <h1 data-sc-cue="0.05" data-sc-kinetic="lines"
                    class="text-4xl sm:text-5xl lg:text-6xl xl:text-[4.25rem] font-extrabold font-display text-ink-950 leading-[1.06] tracking-tight mb-6">
                    Forum Studi Islam<br>
                    <span class="text-primary-700">Politeknik Negeri Padang</span>
                </h1>

                <p data-sc-cue="0.18" class="max-w-[54ch] text-base sm:text-lg text-ink-700 leading-relaxed mb-6">
                    Mewujudkan mahasiswa berkarakter Islami, berilmu, dan berakhlak mulia di lingkungan kampus Politeknik Negeri Padang sejak 1998.
                </p>

                <div data-sc-cue="0.24" class="flex items-center gap-3 mb-8">
                    <span class="h-px w-8 bg-secondary-500" aria-hidden="true"></span>
                    <span class="font-mono text-sm font-semibold tracking-wider text-secondary-700 uppercase">#SatuMenyatukan</span>
                </div>

                <!-- CTAs -->
                <div data-sc-cue="0.30" class="flex flex-wrap items-center gap-3.5">
                    <a href="#tentang" data-sc-magnet="5"
                       class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-primary-600 text-white font-semibold text-sm sm:text-base hover:bg-primary-700 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2">
                        <span>Kenali Kami</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    </a>
                    <a href="#kontak"
                       class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-white border border-ink-300 text-ink-800 font-semibold text-sm sm:text-base hover:border-primary-400 hover:text-primary-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-600/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Hubungi Kami</span>
                    </a>
                </div>
            </div>

            <!-- Plane 3: Dimensional Crest & Institutional Dossier -->
            <div class="lg:col-span-5" data-sc-depth="0.10">
                <div data-sc-cue="0.15" data-sc-tilt="3" class="editorial-panel rounded-3xl p-6 sm:p-8 relative">
                    <!-- Precision corner marks -->
                    <div class="flex items-center justify-between text-xs font-mono text-ink-500 pb-5 mb-6 border-b border-ink-200">
                        <span>EST. 1998 · KM PNP</span>
                        <span class="text-secondary-700 font-semibold">LIMAU MANIS</span>
                    </div>

                    <div class="flex flex-col items-center text-center py-4">
                        <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full bg-ink-50 border border-ink-200 flex items-center justify-center p-5 mb-6">
                            <img src="{{ asset('images/logo-forsipol.png') }}" alt="Lambang Resmi FORSIPOL KM PNP"
                                 class="w-full h-full object-contain">
                        </div>
                        <p class="font-display font-bold text-xl text-ink-900">FORSIPOL - KM - PNP</p>
                        <p class="text-sm text-ink-600 mt-1">Wadah Dakwah, Kajian &amp; Ukhuwah Mahasiswa</p>
                    </div>

                    <!-- Chapter Index Quick Jump -->
                    <div class="mt-6 pt-5 border-t border-ink-200">
                        <p class="text-[11px] font-mono uppercase tracking-widest text-ink-500 mb-3">Indeks Halaman</p>
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            <a href="#tentang" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Tentang</span>
                                <span class="font-mono text-ink-400">01</span>
                            </a>
                            <a href="#visi-misi" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Visi</span>
                                <span class="font-mono text-ink-400">02</span>
                            </a>
                            <a href="#struktur" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Struktur</span>
                                <span class="font-mono text-ink-400">03</span>
                            </a>
                            <a href="#program" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Program</span>
                                <span class="font-mono text-ink-400">04</span>
                            </a>
                            <a href="#galeri" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Galeri</span>
                                <span class="font-mono text-ink-400">05</span>
                            </a>
                            <a href="#kontak" class="px-2.5 py-2 rounded-lg bg-ink-50 border border-ink-200 hover:border-primary-300 hover:text-primary-700 transition-colors flex items-center justify-between">
                                <span class="font-medium">Kontak</span>
                                <span class="font-mono text-ink-400">06</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
