<!-- Chapter 02: Visi, Misi & Tujuan (Scroll-Craft Pinned Chaptered Editorial) -->
<section id="visi-misi" data-sc-act="visi-misi" class="relative py-20 sm:py-28 bg-ink-50 border-b border-ink-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start sc-track" data-sc-steps>

            <!-- Pinned Left Editorial Stage (Desktop Sticky; Natural Flow on Mobile) -->
            <div class="lg:col-span-5 sc-pin sc-pin--sticky space-y-6">
                <div data-sc-cue="0">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-secondary-700 mb-3">
                        02 / Arah &amp; Tujuan
                    </p>
                    <h2 data-sc-cue="0" data-sc-kinetic="lines" class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold font-display text-ink-950 leading-tight mb-4">
                        Visi, Misi &amp;<br>
                        <span class="text-secondary-700">Tujuan Organisasi</span>
                    </h2>
                    <p class="text-ink-600 text-base leading-relaxed max-w-[42ch]">
                        Landasan gerak dakwah kampus yang menyatukan keteguhan akhlak dan kecakapan intelektual mahasiswa vokasi.
                    </p>
                </div>

                <!-- Scroll-Coupled Chapter Progress Meter -->
                <div class="hidden lg:block rounded-xl bg-white border border-ink-200 p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-mono uppercase tracking-wider text-ink-500">Fokus Bab</span>
                        <span data-sc-active-step-label class="font-semibold text-primary-700">Visi Utama</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-ink-100 overflow-hidden">
                        <div data-sc-chapter-meter class="h-full w-full bg-primary-600 origin-left transition-transform duration-300" style="transform: scaleX(0.2);"></div>
                    </div>
                </div>

                <!-- Visi Manifesto Card -->
                <div data-sc-cue="0.1" data-sc-step data-sc-step-title="Visi Utama"
                     class="editorial-step rounded-3xl p-6 sm:p-8 relative">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-secondary-700 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-secondary-500"></span>
                            Visi Kami
                        </span>
                        <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <blockquote class="font-display text-lg sm:text-xl font-bold text-ink-900 leading-relaxed">
                        "Suplai Alumni yang <span class="text-secondary-700 underline decoration-secondary-300 underline-offset-4">berafiliasi kepada islam</span> dan optimalisasi peran kampus dalam upaya mentransformasi masyarakat menuju <span class="text-primary-700 underline decoration-primary-300 underline-offset-4">masyarakat madani</span>."
                    </blockquote>
                </div>
            </div>

            <!-- Right Scrolling Narrative Steps: Misi & Tujuan -->
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-ink-200">
                    <h3 class="font-display font-bold text-xl sm:text-2xl text-ink-950">Misi Kami</h3>
                    <span class="font-mono text-xs text-ink-500">04 LANGKAH STRATEGIS</span>
                </div>

                @php
                    $missions = [
                        [
                            'num' => '01',
                            'title' => 'Dakwah & Kajian',
                            'desc' => 'Menyelenggarakan kegiatan dakwah dan kajian keislaman secara rutin bagi mahasiswa Politeknik Negeri Padang untuk meningkatkan pemahaman agama Islam.',
                            'accent' => 'primary',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Silaturahmi & Ukhuwah',
                            'desc' => 'Membina dan mempererat silaturahmi serta ukhuwah Islamiyah antar mahasiswa muslim di lingkungan Politeknik Negeri Padang.',
                            'accent' => 'secondary',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Pengembangan SDM',
                            'desc' => 'Menjadi pusat pengembangan sumber daya manusia yang berbasis nilai-nilai Islam, menggabungkan kompetensi vokasi dengan karakter religius.',
                            'accent' => 'primary',
                        ],
                        [
                            'num' => '04',
                            'title' => 'Pemahaman Komprehensif',
                            'desc' => 'Membekali mahasiswa dengan pemahaman agama Islam yang komprehensif dan moderat di samping kompetensi teknis yang dipelajari di kampus.',
                            'accent' => 'secondary',
                        ],
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach($missions as $idx => $misi)
                        <article data-sc-cue="{{ number_format($idx * 0.06, 2) }}"
                                 data-sc-step
                                 data-sc-step-title="Misi {{ $misi['num'] }}: {{ $misi['title'] }}"
                                 class="editorial-step rounded-2xl p-6 sm:p-7">
                            <div class="flex items-start gap-4 sm:gap-5">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 font-mono font-bold text-sm
                                    {{ $misi['accent'] === 'primary' ? 'bg-primary-100 text-primary-800 border border-primary-200' : 'bg-secondary-100 text-secondary-800 border border-secondary-200' }}">
                                    {{ $misi['num'] }}
                                </div>
                                <div>
                                    <h4 class="font-display font-bold text-lg text-ink-900 mb-1.5">{{ $misi['title'] }}</h4>
                                    <p class="text-ink-600 text-sm sm:text-base leading-relaxed max-w-[60ch]">
                                        {{ $misi['desc'] }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Tujuan Organisasi Block -->
                <div data-sc-cue="0.2"
                     data-sc-step
                     data-sc-step-title="Tujuan Organisasi"
                     class="editorial-step rounded-3xl p-6 sm:p-8 mt-8">
                    <div class="flex items-center justify-between pb-4 mb-6 border-b border-ink-200">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-widest text-primary-700 mb-1">Muara Gerakan</p>
                            <h3 class="font-display text-xl sm:text-2xl font-bold text-ink-950">Tujuan Organisasi</h3>
                        </div>
                        <span class="font-mono text-xs text-ink-500">4 TARGET UTAMA</span>
                    </div>

                    <ul class="divide-y divide-ink-200">
                        <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-ink-700 leading-relaxed text-sm sm:text-base">Terbentuknya pribadi muslim yang <strong class="text-ink-950 font-semibold">kaffah</strong>.</p>
                        </li>
                        <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-ink-700 leading-relaxed text-sm sm:text-base">Terwujudnya budaya <strong class="text-ink-950 font-semibold">saling mengajak</strong> ke arah yang lebih baik.</p>
                        </li>
                        <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-ink-700 leading-relaxed text-sm sm:text-base">Mensuplai alumni PNP yang <strong class="text-ink-950 font-semibold">berafiliasi kepada Islam</strong> setelah pasca kampus.</p>
                        </li>
                        <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-ink-700 leading-relaxed text-sm sm:text-base">Terciptanya kampus PNP madani dengan <strong class="text-ink-950 font-semibold">suasana Islam</strong>.</p>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
