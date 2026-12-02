<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md border-b border-ink-200 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                        <img src="{{ asset('images/logo-forsipol.png') }}" alt="Logo FORSIPOL" class="h-9 w-9 object-contain transition-transform group-hover:scale-105">
                        <div class="flex flex-col justify-center">
                            <span class="font-bold text-base text-ink-950 font-display leading-tight">
                                FORSIPOL <span class="text-primary-700">KM PNP</span>
                            </span>
                            <span class="text-[10px] font-mono font-medium text-ink-500 uppercase tracking-wider leading-tight hidden sm:block">
                                Sistem Informasi
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Desktop lg+) -->
                <div class="hidden lg:ms-6 lg:flex lg:items-stretch lg:space-x-2">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                        {{ __('Dasbor') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.members.index')" :active="request()->routeIs('admin.members.*')" class="whitespace-nowrap">
                            {{ __('Anggota') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.pengkaderans.index')" :active="request()->routeIs('admin.pengkaderans.*')" class="whitespace-nowrap">
                            {{ __('Pengkaderan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')" class="whitespace-nowrap">
                            {{ __('Kegiatan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.meetings.index')" :active="request()->routeIs('admin.meetings.*')" class="whitespace-nowrap">
                            {{ __('Rapat') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" class="whitespace-nowrap">
                            {{ __('Pengaturan') }}
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('member.attendances.create')" :active="request()->routeIs('member.attendances.*')" class="whitespace-nowrap">
                        {{ __('Presensi') }}
                    </x-nav-link>
                    @if(Auth::user()->role !== 'calon_anggota')
                        <x-nav-link :href="route('member.cash-payments.create')" :active="request()->routeIs('member.cash-payments.*')" class="whitespace-nowrap">
                            {{ __('Bayar Kas') }}
                        </x-nav-link>
                    @endif
                    @if(in_array(Auth::user()->role, ['bendahara', 'admin']))
                        <x-nav-link :href="route('bendahara.cash-payments.index')" :active="request()->routeIs('bendahara.cash-payments.*')" class="whitespace-nowrap">
                            {{ __('Kas Umum') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'bendahara')
                        <x-nav-link :href="route('bendahara.profile.edit')" :active="request()->routeIs('bendahara.profile.*')" class="whitespace-nowrap">
                            {{ __('Rekening') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown (Desktop lg+) -->
            <div class="hidden lg:flex lg:items-center lg:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-ink-200 text-sm font-semibold rounded-full text-ink-800 bg-ink-50 hover:bg-primary-50 hover:border-primary-200 hover:text-primary-800 focus:outline-none transition duration-150">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-primary-600 text-white text-xs font-bold flex items-center justify-center">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="max-w-[130px] truncate">{{ Auth::user()->name }}</span>
                            </div>

                            <div class="ms-1.5 text-ink-500">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-ink-100">
                            <p class="text-xs text-ink-500">Login sebagai</p>
                            <p class="text-sm font-semibold text-ink-900 truncate">{{ Auth::user()->jabatan ?? 'Anggota' }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-red-700 hover:text-red-800 hover:bg-red-50">
                                {{ __('Keluar (Log Out)') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile + Tablet) -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" :aria-expanded="open.toString()" aria-label="Buka navigasi"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-ink-700 hover:text-primary-700 hover:bg-ink-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden bg-white border-t border-ink-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dasbor') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.members.index')" :active="request()->routeIs('admin.members.*')">
                    {{ __('Anggota') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.pengkaderans.index')" :active="request()->routeIs('admin.pengkaderans.*')">
                    {{ __('Pengkaderan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                    {{ __('Kegiatan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.meetings.index')" :active="request()->routeIs('admin.meetings.*')">
                    {{ __('Rapat & Presensi') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">
                    {{ __('Pengaturan') }}
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('member.attendances.create')" :active="request()->routeIs('member.attendances.*')">
                {{ __('Presensi') }}
            </x-responsive-nav-link>
            @if(Auth::user()->role !== 'calon_anggota')
                <x-responsive-nav-link :href="route('member.cash-payments.create')" :active="request()->routeIs('member.cash-payments.*')">
                    {{ __('Bayar Kas') }}
                </x-responsive-nav-link>
            @endif
            @if(in_array(Auth::user()->role, ['bendahara', 'admin']))
                <x-responsive-nav-link :href="route('bendahara.cash-payments.index')" :active="request()->routeIs('bendahara.cash-payments.*')">
                    {{ __('Keuangan Kas') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'bendahara')
                <x-responsive-nav-link :href="route('bendahara.profile.edit')" :active="request()->routeIs('bendahara.profile.*')">
                    {{ __('Rekening Kas') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-2 border-t border-ink-200">
            <div class="px-4">
                <div class="font-semibold text-base text-ink-900">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-primary-700">{{ Auth::user()->jabatan ?? 'Anggota' }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-700">
                        {{ __('Keluar (Log Out)') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
