<!-- Navbar -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 px-3 sm:px-4 md:px-6 pt-3 sm:pt-4 pointer-events-none">
    <div class="max-w-7xl mx-auto navbar-floating rounded-2xl pointer-events-auto relative overflow-hidden">
        <div class="px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 sm:h-[72px]">

                <!-- Brand -->
                <a href="/#hero" class="flex items-center gap-3 group shrink-0">
                    <img src="{{ asset('images/logo-forsipol.png') }}" alt="Logo FORSIPOL"
                         class="h-10 w-10 sm:h-11 sm:w-11 object-contain transition-transform duration-300 group-hover:scale-105">
                    <div>
                        <span class="text-base sm:text-lg font-bold font-display text-ink-900 tracking-tight leading-none block">
                            FORSIPOL <span class="text-primary-700">KM PNP</span>
                        </span>
                        <span class="text-[11px] font-medium text-ink-600 leading-tight hidden sm:block mt-0.5">
                            Forum Studi Islam Politeknik
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-1">
                    <a href="/#hero" data-sc-nav="hero" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Beranda</a>
                    <a href="/#tentang" data-sc-nav="tentang" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Tentang</a>
                    <a href="/#visi-misi" data-sc-nav="visi-misi" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Visi &amp; Misi</a>
                    <a href="/#struktur" data-sc-nav="struktur" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Struktur</a>
                    <a href="/#program" data-sc-nav="program" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Program</a>
                    <a href="/#galeri" data-sc-nav="galeri" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Galeri</a>
                    <a href="/#kontak" data-sc-nav="kontak" class="nav-link-editorial px-3 py-2 text-sm font-medium text-ink-700 hover:text-primary-700">Kontak</a>

                    <div class="h-5 w-px bg-ink-200 mx-2.5" aria-hidden="true"></div>

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 hover:border-primary-300 transition-colors">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="ml-1.5 px-5 py-2 rounded-full text-sm font-semibold bg-primary-600 text-white hover:bg-primary-700 transition-colors shadow-xs">
                        Gabung Sekarang
                    </a>
                </div>

                <!-- Mobile / Tablet Menu Button -->
                <button id="menu-toggle"
                        type="button"
                        aria-controls="mobile-menu"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-ink-200 bg-white text-ink-800 hover:bg-ink-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-600/30">
                    <svg id="menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-ink-200 bg-white">
            <div class="px-4 py-4 space-y-1">
                <a href="/#hero" data-sc-mobile-nav="hero" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Beranda</span>
                    <span class="font-mono text-xs text-ink-400">00</span>
                </a>
                <a href="/#tentang" data-sc-mobile-nav="tentang" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Tentang Kami</span>
                    <span class="font-mono text-xs text-ink-400">01</span>
                </a>
                <a href="/#visi-misi" data-sc-mobile-nav="visi-misi" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Visi &amp; Misi</span>
                    <span class="font-mono text-xs text-ink-400">02</span>
                </a>
                <a href="/#struktur" data-sc-mobile-nav="struktur" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Struktur Kepengurusan</span>
                    <span class="font-mono text-xs text-ink-400">03</span>
                </a>
                <a href="/#program" data-sc-mobile-nav="program" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Program Kerja</span>
                    <span class="font-mono text-xs text-ink-400">04</span>
                </a>
                <a href="/#galeri" data-sc-mobile-nav="galeri" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Galeri Kegiatan</span>
                    <span class="font-mono text-xs text-ink-400">05</span>
                </a>
                <a href="/#kontak" data-sc-mobile-nav="kontak" class="mobile-nav-item flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-ink-700 hover:bg-ink-100 hover:text-primary-700 transition-colors">
                    <span>Kontak &amp; Lokasi</span>
                    <span class="font-mono text-xs text-ink-400">06</span>
                </a>

                <div class="pt-3 mt-3 border-t border-ink-200 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl text-center text-sm font-semibold text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 transition-colors">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 rounded-xl text-center text-sm font-semibold bg-primary-600 text-white hover:bg-primary-700 transition-colors">
                        Gabung
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll-Craft Reading Progress Rail -->
        <div class="h-[2px] w-full bg-ink-200/70" aria-hidden="true">
            <div class="h-full w-full bg-primary-600 sc-page-progress"></div>
        </div>
    </div>
</nav>

<style>
    .mobile-nav-item.is-active {
        background-color: var(--color-primary-50);
        color: var(--color-primary-700);
        font-weight: 600;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('menu-icon-open');
        const iconClose = document.getElementById('menu-icon-close');

        if (!toggle || !menu) return;

        const setOpen = (isOpen) => {
            menu.classList.toggle('hidden', !isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            iconOpen.classList.toggle('hidden', isOpen);
            iconClose.classList.toggle('hidden', !isOpen);
        };

        toggle.addEventListener('click', () => {
            const isCurrentlyHidden = menu.classList.contains('hidden');
            setOpen(isCurrentlyHidden);
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });
    });
</script>
