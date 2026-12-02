<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Dasbor Presidium</p>
                <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                    Selamat Datang, {{ $user->name }}
                </h1>
            </div>
            <span class="inline-flex items-center w-fit px-3 py-1 rounded-full text-xs font-semibold bg-secondary-50 text-secondary-800 border border-secondary-200">
                {{ $user->jabatan ?? 'Ketua Umum' }}
            </span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- BIODATA CARD --}}
            <section class="operate-card rounded-2xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-ink-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold font-display text-ink-950">Biodata Admin (Presidium)</h2>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 px-3.5 py-1.5 rounded-xl transition-colors w-fit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Biodata</span>
                    </a>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-5">
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Nama Lengkap</dt>
                            <dd class="mt-1 text-ink-950 font-semibold text-sm sm:text-base truncate">{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Email</dt>
                            <dd class="mt-1 text-ink-800 text-sm sm:text-base truncate">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">No. WhatsApp</dt>
                            <dd class="mt-1 text-ink-800 font-mono text-sm sm:text-base">{{ $user->no_whatsapp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Jenis Kelamin</dt>
                            <dd class="mt-1 text-ink-900 text-sm sm:text-base">
                                @if($user->jenis_kelamin === 'L' || $user->jenis_kelamin === 'Laki-laki') Laki-laki
                                @elseif($user->jenis_kelamin === 'P' || $user->jenis_kelamin === 'Perempuan') Perempuan
                                @else -
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Departemen</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-50 text-primary-800 border border-primary-200">
                                    {{ $user->departemen ?? 'Presidium' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Jabatan</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-secondary-50 text-secondary-800 border border-secondary-200">
                                    {{ $user->jabatan ?? 'Ketua Umum' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Angkatan</dt>
                            <dd class="mt-1 text-ink-900 font-mono text-sm sm:text-base">{{ $user->angkatan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Status Keanggotaan</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                    {{ $user->role === 'admin' ? 'bg-red-50 text-red-800 border-red-200' : ($user->role === 'bendahara' ? 'bg-primary-50 text-primary-800 border-primary-200' : 'bg-green-50 text-green-800 border-green-200') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </dd>
                        </div>
                    </div>
                </div>
            </section>

            {{-- REKAP KEHADIRAN --}}
            <section class="operate-card rounded-2xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-ink-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold font-display text-ink-950">Rekap Kehadiran</h2>
                    </div>
                    <span class="text-xl sm:text-2xl font-bold font-display tabular-nums {{ $rekapKehadiran['persentase'] >= 75 ? 'text-green-700' : ($rekapKehadiran['persentase'] >= 50 ? 'text-secondary-700' : 'text-red-700') }}">
                        {{ $rekapKehadiran['persentase'] }}%
                    </span>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs sm:text-sm font-medium text-ink-600">Persentase Kehadiran</span>
                            <span class="text-xs font-mono text-ink-500 tabular-nums">{{ $rekapKehadiran['hadir'] }} / {{ $rekapKehadiran['total'] }}</span>
                        </div>
                        <div class="w-full bg-ink-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500
                                {{ $rekapKehadiran['persentase'] >= 75 ? 'bg-green-600' : ($rekapKehadiran['persentase'] >= 50 ? 'bg-secondary-600' : 'bg-red-600') }}"
                                style="width: {{ $rekapKehadiran['persentase'] }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5 sm:gap-4">
                        <div class="text-center p-3.5 rounded-xl bg-ink-50 border border-ink-200">
                            <p class="text-xl sm:text-2xl font-bold font-display text-ink-900 tabular-nums">{{ $rekapKehadiran['total'] }}</p>
                            <p class="text-xs text-ink-600 mt-1">Total Rapat</p>
                        </div>
                        <div class="text-center p-3.5 rounded-xl bg-green-50 border border-green-200">
                            <p class="text-xl sm:text-2xl font-bold font-display text-green-700 tabular-nums">{{ $rekapKehadiran['hadir'] }}</p>
                            <p class="text-xs text-green-800 mt-1">Hadir</p>
                        </div>
                        <div class="text-center p-3.5 rounded-xl bg-primary-50 border border-primary-200">
                            <p class="text-xl sm:text-2xl font-bold font-display text-primary-700 tabular-nums">{{ $rekapKehadiran['izin'] }}</p>
                            <p class="text-xs text-primary-800 mt-1">Izin</p>
                        </div>
                        <div class="text-center p-3.5 rounded-xl bg-secondary-50 border border-secondary-200">
                            <p class="text-xl sm:text-2xl font-bold font-display text-secondary-700 tabular-nums">{{ $rekapKehadiran['sakit'] }}</p>
                            <p class="text-xs text-secondary-800 mt-1">Sakit</p>
                        </div>
                        <div class="text-center p-3.5 rounded-xl bg-red-50 border border-red-200">
                            <p class="text-xl sm:text-2xl font-bold font-display text-red-700 tabular-nums">{{ $rekapKehadiran['alpa'] }}</p>
                            <p class="text-xs text-red-800 mt-1">Alpa</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- STATUS PEMBAYARAN KAS --}}
            <section class="operate-card rounded-2xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-ink-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-secondary-100 text-secondary-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold font-display text-ink-950">Status Pembayaran Kas — {{ $tahun }}</h2>
                    </div>
                    <span class="inline-flex items-center w-fit text-xs font-mono font-semibold text-secondary-800 bg-secondary-50 border border-secondary-200 px-3 py-1 rounded-full tabular-nums">
                        {{ $totalLunas }}/12 Bulan Lunas
                    </span>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                        @foreach($statusKas as $bln => $kas)
                            <div class="p-3.5 rounded-xl border transition-colors
                                {{ $kas['status'] === 'Lunas'
                                    ? 'bg-green-50/80 border-green-300'
                                    : 'bg-ink-50 border-ink-200' }}">
                                <p class="text-xs sm:text-sm font-semibold text-ink-900">{{ $kas['nama_bulan'] }}</p>
                                @if($kas['status'] === 'Lunas')
                                    <div class="mt-2">
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-800">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Lunas
                                        </span>
                                        <p class="text-xs font-mono text-ink-700 mt-1 tabular-nums">Rp {{ number_format($kas['jumlah'], 0, ',', '.') }}</p>
                                        <p class="text-[11px] font-mono text-ink-500 hidden sm:block">{{ $kas['tanggal'] }}</p>
                                    </div>
                                @else
                                    <div class="mt-2">
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-red-700">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                            Belum
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
