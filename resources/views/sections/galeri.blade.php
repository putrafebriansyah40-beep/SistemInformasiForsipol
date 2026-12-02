@php
    $galleryItems = [
        [
            'src' => asset('images/Kajian-Rutin.jpeg'),
            'badge' => 'Kajian',
            'title' => 'Kajian Rutin Keislaman',
            'caption' => 'Halaqah mingguan membahas tema-tema keislaman',
            'featured' => true,
            'tone' => 'primary',
        ],
        [
            'src' => asset('images/Bakti-Sosial.jpeg'),
            'badge' => 'Sosial',
            'title' => 'Bakti Sosial',
            'caption' => 'Pengabdian kepada masyarakat',
            'featured' => false,
            'tone' => 'secondary',
        ],
        [
            'src' => asset('images/Kaderisasi.jpeg'),
            'badge' => 'Kaderisasi',
            'title' => 'Kaderisasi',
            'caption' => 'Pembinaan dan penerimaan anggota baru',
            'featured' => false,
            'tone' => 'primary',
        ],
        [
            'src' => asset('images/Tahsin.jpeg'),
            'badge' => 'Tahsin',
            'title' => "Tahsin Al-Qur'an",
            'caption' => "Perbaikan bacaan Al-Qur'an",
            'featured' => false,
            'tone' => 'secondary',
        ],
        [
            'src' => asset('images/Panahan.jpeg'),
            'badge' => 'Olahraga',
            'title' => 'Latihan Panahan',
            'caption' => 'Menghidupkan sunnah memanah',
            'featured' => false,
            'tone' => 'primary',
        ],
        [
            'src' => asset('images/Pekan-Kreativitas-Teknologi-OlahragadanSeni.jpeg'),
            'badge' => 'Event',
            'title' => 'Pekan Kreativitas',
            'caption' => 'Teknologi, Olahraga, dan Seni',
            'featured' => false,
            'tone' => 'secondary',
        ],
        [
            'src' => asset('images/Rihlah.jpeg'),
            'badge' => 'Rihlah',
            'title' => 'Rihlah',
            'caption' => 'Perjalanan dan tadabbur alam',
            'featured' => false,
            'tone' => 'primary',
        ],
    ];
@endphp

<!-- Chapter 05: Galeri Dokumentasi -->
<section id="galeri" data-sc-act="galeri"
         x-data="{ activePhoto: null }"
         @keydown.escape.window="activePhoto = null"
         class="relative py-20 sm:py-28 bg-white border-b border-ink-200 overflow-x-clip">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Editorial Header -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-14 pb-8 border-b border-ink-200">
            <div class="lg:col-span-7" data-sc-cue="0">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-secondary-700 mb-3">
                    05 / Dokumentasi
                </p>
                <h2 data-sc-cue="0" data-sc-kinetic="lines" class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold font-display text-ink-950 leading-tight">
                    Dokumentasi <span class="text-secondary-700">Kegiatan</span>
                </h2>
            </div>
            <div class="lg:col-span-5" data-sc-cue="0.1">
                <p class="text-ink-600 text-sm sm:text-base leading-relaxed max-w-[48ch]">
                    Momen nyata kebersamaan, kajian, dan aksi kemahasiswaan FORSIPOL. Klik foto untuk melihat ukuran penuh.
                </p>
            </div>
        </div>

        <!-- Gallery Mosaic (Always-legible captions on desktop & touch devices) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($galleryItems as $idx => $item)
                <button type="button"
                        @click="activePhoto = {{ \Illuminate\Support\Js::from($item) }}"
                        data-sc-cue="{{ number_format($idx * 0.05, 2) }}"
                        data-sc-tilt="2"
                        class="group relative text-left rounded-2xl overflow-hidden border border-ink-200 bg-ink-950 focus:outline-none focus:ring-2 focus:ring-primary-600 {{ $item['featured'] ? 'sm:col-span-2 lg:col-span-2 lg:row-span-2' : '' }}">
                    <div class="{{ $item['featured'] ? 'aspect-[16/10] lg:h-full lg:aspect-auto' : 'aspect-[4/3]' }} w-full overflow-hidden">
                        <img src="{{ $item['src'] }}" alt="{{ $item['title'] }}" loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>

                    <!-- Persistent Accessible Scrim Caption -->
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950/90 via-ink-950/25 to-transparent flex items-end p-5 sm:p-6">
                        <div class="w-full flex items-end justify-between gap-4">
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold tracking-wide mb-2 {{ $item['tone'] === 'primary' ? 'bg-primary-600 text-white' : 'bg-secondary-600 text-white' }}">
                                    {{ $item['badge'] }}
                                </span>
                                <h3 class="text-white font-bold font-display {{ $item['featured'] ? 'text-xl sm:text-2xl' : 'text-base sm:text-lg' }}">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="text-ink-200 text-xs sm:text-sm mt-0.5">{{ $item['caption'] }}</p>
                            </div>
                            <span class="w-8 h-8 rounded-full bg-white/15 text-white flex items-center justify-center shrink-0 group-hover:bg-white group-hover:text-ink-950 transition-colors" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            </span>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Accessible Lightbox Preview -->
    <div x-show="activePhoto"
         x-transition.opacity.duration.200ms
         style="display: none;"
         role="dialog"
         aria-modal="true"
         class="fixed inset-0 z-50 flex items-center justify-center bg-ink-950/85 backdrop-blur-xs p-4 sm:p-8"
         @click.self="activePhoto = null">
        <div class="relative max-w-4xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl border border-ink-200">
            <button type="button"
                    @click="activePhoto = null"
                    aria-label="Tutup pratinjau foto"
                    class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-ink-950/75 text-white hover:bg-ink-950 flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <template x-if="activePhoto">
                <div>
                    <div class="bg-ink-950 max-h-[70vh] flex items-center justify-center overflow-hidden">
                        <img :src="activePhoto.src" :alt="activePhoto.title" class="w-full h-full max-h-[70vh] object-contain">
                    </div>
                    <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <span class="font-mono text-xs uppercase tracking-widest text-primary-700 font-semibold" x-text="activePhoto.badge"></span>
                            <h3 class="font-display font-bold text-xl text-ink-950" x-text="activePhoto.title"></h3>
                        </div>
                        <p class="text-sm text-ink-600" x-text="activePhoto.caption"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
