@php
    $departments = [
        [
            'code' => '01',
            'name' => 'Biro Humas Kestari',
            'subtitle' => 'Hubungan Masyarakat & Kesekretariatan',
            'ikhwan' => 'Fauzan Alamsyah',
            'akhwat' => 'Syifa Amelia',
            'desc' => 'Bertanggung jawab dalam pengelolaan administrasi, persuratan, kesekretariatan organisasi, serta membina hubungan masyarakat baik di internal maupun eksternal kampus.',
            'tone' => 'primary',
            'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
        ],
        [
            'code' => '02',
            'name' => 'Kaderisasi & PSDM',
            'subtitle' => 'Pengembangan Sumber Daya Manusia',
            'ikhwan' => 'Anrian Jabari Maulana',
            'akhwat' => 'Fadhila Rahmi',
            'desc' => 'Mengelola alur rekrutmen kader baru, pembinaan anggota secara berkala, peningkatan kapasitas kepemimpinan (leadership), serta evaluasi kinerja pengurus untuk memastikan regenerasi yang sehat.',
            'tone' => 'secondary',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'code' => '03',
            'name' => "Syi'ar Islam",
            'subtitle' => 'Dakwah & Kajian Keislaman',
            'ikhwan' => 'M. Rohil Hafzi',
            'akhwat' => 'Hashifah Yuliani',
            'desc' => "Menyelenggarakan kegiatan dakwah kampus, memfasilitasi kajian-kajian keislaman rutin, mengorganisir perayaan hari besar Islam, serta menebarkan syi'ar dan nilai-nilai Islami di lingkungan kampus.",
            'tone' => 'primary',
            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'code' => '04',
            'name' => 'Multimedia',
            'subtitle' => 'Desain, Konten & Media Dakwah',
            'ikhwan' => 'Haikal Amanatullah',
            'akhwat' => 'Absa Fadila',
            'desc' => 'Bertanggung jawab mengelola seluruh media sosial organisasi, mendesain grafis pamflet/poster, memproduksi konten dakwah digital yang kreatif, serta melakukan dokumentasi foto dan video pada setiap acara.',
            'tone' => 'secondary',
            'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
        ],
        [
            'code' => '05',
            'name' => 'Produksi',
            'subtitle' => 'Logistik & Perlengkapan',
            'ikhwan' => 'Raffi Alfatah',
            'akhwat' => 'Nayla Khayira Abi Manez',
            'desc' => 'Mengatur penyediaan logistik, pemeliharaan perlengkapan dan inventaris organisasi, serta memberikan dukungan kebutuhan teknis operasional dalam setiap penyelenggaraan acara FORSIPOL.',
            'tone' => 'primary',
            'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
        ],
    ];
@endphp

<!-- Chapter 03: Struktur Organisasi -->
<section id="struktur" data-sc-act="struktur" class="relative py-20 sm:py-28 bg-white border-b border-ink-200 overflow-x-clip">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Editorial Header -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-14 pb-8 border-b border-ink-200">
            <div class="lg:col-span-7" data-sc-cue="0">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-primary-700 mb-3">
                    03 / Kepengurusan
                </p>
                <h2 data-sc-cue="0" data-sc-kinetic="lines" class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold font-display text-ink-950 leading-tight">
                    Struktur <span class="text-primary-700">Organisasi</span>
                </h2>
            </div>
            <div class="lg:col-span-5" data-sc-cue="0.1">
                <p class="text-ink-600 text-sm sm:text-base leading-relaxed max-w-[48ch]">
                    Barisan pengurus FORSIPOL KM PNP yang menggerakkan dakwah, pembinaan kader, dan layanan kemahasiswaan.
                </p>
            </div>
        </div>

        <!-- Presidium Hierarchy -->
        <div class="mb-16">
            <p class="font-mono text-xs uppercase tracking-widest text-ink-500 text-center mb-8">Presidium &amp; Pimpinan Inti</p>

            <!-- Ketua Umum -->
            <div class="flex justify-center" data-sc-cue="0.05">
                <div class="w-full max-w-sm rounded-2xl border-2 border-primary-600/30 bg-primary-50/50 p-6 text-center shadow-xs">
                    <div class="w-14 h-14 mx-auto mb-3.5 rounded-full bg-primary-600 text-white flex items-center justify-center font-display font-bold text-lg">
                        MF
                    </div>
                    <p class="font-mono text-[11px] font-semibold uppercase tracking-widest text-primary-700 mb-1">Ketua Umum</p>
                    <h3 class="font-display font-bold text-xl text-ink-950">Muhamad Fajar</h3>
                </div>
            </div>

            <!-- Connector -->
            <div class="flex justify-center" aria-hidden="true">
                <div class="w-px h-8 bg-ink-300"></div>
            </div>

            <!-- Ketua Keputrian + Koordinator -->
            <div class="flex justify-center" data-sc-cue="0.1">
                <div class="w-full max-w-sm rounded-2xl border border-secondary-300 bg-secondary-50/60 p-6 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-secondary-600 text-white flex items-center justify-center font-display font-bold text-base">
                        TM
                    </div>
                    <p class="font-mono text-[11px] font-semibold uppercase tracking-widest text-secondary-700 mb-1">Ketua Keputrian</p>
                    <h3 class="font-display font-bold text-lg text-ink-950">Tania Mardevri Yanti</h3>
                    <div class="mt-4 pt-3.5 border-t border-secondary-200/80">
                        <p class="text-xs text-ink-500">Koordinator Dept. Keputrian</p>
                        <p class="text-sm font-semibold text-ink-900 mt-0.5">Nuzuli Rizka Karimah</p>
                    </div>
                </div>
            </div>

            <!-- Branching Connector -->
            <div class="max-w-xl mx-auto hidden sm:block" aria-hidden="true">
                <div class="flex justify-center"><div class="w-px h-6 bg-ink-300"></div></div>
                <div class="h-px bg-ink-300 mx-16"></div>
                <div class="grid grid-cols-2">
                    <div class="flex justify-center"><div class="w-px h-5 bg-ink-300"></div></div>
                    <div class="flex justify-center"><div class="w-px h-5 bg-ink-300"></div></div>
                </div>
            </div>
            <div class="flex justify-center sm:hidden" aria-hidden="true">
                <div class="w-px h-6 bg-ink-300"></div>
            </div>

            <!-- Sekretaris & Bendahara Umum -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl mx-auto" data-sc-cue="0.15">
                <div class="rounded-2xl border border-ink-200 bg-white p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-primary-700">Sekretaris Umum</p>
                        <h4 class="font-display font-bold text-lg text-ink-950">Ilham Alfajri</h4>
                    </div>
                </div>

                <div class="rounded-2xl border border-ink-200 bg-white p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-secondary-100 text-secondary-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-secondary-700">Bendahara Umum</p>
                        <h4 class="font-display font-bold text-lg text-ink-950">Viandini</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Departemen & Biro -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-display font-bold text-2xl text-ink-950">Departemen &amp; Biro</h3>
                <span class="font-mono text-xs text-ink-500">05 UNIT KERJA</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($departments as $idx => $dept)
                    <div x-data="{ open: false }"
                         data-sc-cue="{{ number_format($idx * 0.05, 2) }}"
                         class="rounded-2xl border border-ink-200 bg-ink-50/40 overflow-hidden flex flex-col justify-between hover:border-primary-300 transition-colors">

                        <div>
                            <!-- Card Header -->
                            <div class="px-6 py-4 bg-white border-b border-ink-200 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $dept['tone'] === 'primary' ? 'bg-primary-100 text-primary-700' : 'bg-secondary-100 text-secondary-700' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $dept['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-display font-bold text-ink-950 text-base truncate">{{ $dept['name'] }}</h4>
                                        <p class="text-xs text-ink-500 truncate">{{ $dept['subtitle'] }}</p>
                                    </div>
                                </div>
                                <span class="font-mono text-xs text-ink-400 shrink-0">{{ $dept['code'] }}</span>
                            </div>

                            <!-- Coordinators -->
                            <div class="p-6 space-y-3.5">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-ink-500">Koordinator</p>
                                        <p class="font-semibold text-sm text-ink-900">{{ $dept['ikhwan'] }}</p>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-primary-50 text-primary-700 border border-primary-200">Ikhwan</span>
                                </div>

                                <div class="flex items-center justify-between gap-3 pt-3 border-t border-ink-200/70">
                                    <div>
                                        <p class="text-xs text-ink-500">Koordinator Akhwat</p>
                                        <p class="font-semibold text-sm text-ink-900">{{ $dept['akhwat'] }}</p>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-secondary-50 text-secondary-700 border border-secondary-200">Akhwat</span>
                                </div>
                            </div>
                        </div>

                        <!-- Accessible Accordion -->
                        <div class="px-6 py-3.5 bg-white border-t border-ink-200">
                            <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="flex items-center justify-between w-full text-left text-xs font-semibold uppercase tracking-wider text-ink-700 hover:text-primary-700 transition-colors focus:outline-none">
                                <span>Rincian Tugas</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-transition.opacity.duration.200ms style="display: none;"
                                 class="mt-3 text-sm text-ink-600 leading-relaxed">
                                {{ $dept['desc'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
