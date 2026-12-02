<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pengkaderans.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                Kelola Sesi &amp; Kehadiran Pengkaderan
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Info Pengkaderan --}}
            <div class="rounded-2xl bg-ink-950 text-white p-6 sm:p-8 border border-white/10">
                <p class="font-mono text-xs uppercase tracking-widest text-secondary-300 mb-1.5">Program Pengkaderan</p>
                <h2 class="text-2xl font-bold font-display mb-1">{{ $pengkaderan->nama_pengkaderan }}</h2>
                <p class="text-ink-300 text-sm">{{ $pengkaderan->lokasi ?? 'Lokasi tidak ditentukan' }}</p>

                @if($pengkaderan->deskripsi)
                <div class="mt-5 pt-4 border-t border-white/15">
                    <p class="text-xs font-mono text-ink-400 uppercase tracking-wider mb-1.5">Deskripsi</p>
                    <p class="text-sm text-ink-200 leading-relaxed">{{ $pengkaderan->deskripsi }}</p>
                </div>
                @endif
            </div>

            {{-- Form Tambah Sesi --}}
            <div class="operate-card rounded-2xl p-6">
                <h3 class="font-bold font-display text-ink-950 mb-4">Tambah Sesi Baru</h3>
                <form action="{{ route('admin.pengkaderans.sesis.store', $pengkaderan) }}" method="POST" class="flex flex-wrap gap-4 items-end">
                    @csrf
                    <div class="flex-1 min-w-[200px]">
                        <x-input-label for="nama_sesi" :value="__('Nama Sesi *')" />
                        <x-text-input id="nama_sesi" class="block mt-1.5 w-full" type="text" name="nama_sesi" placeholder="Misal: Hari 1 - Pagi" required />
                    </div>
                    <div class="w-full sm:w-auto">
                        <x-input-label for="waktu_mulai" :value="__('Waktu Mulai *')" />
                        <x-text-input id="waktu_mulai" class="block mt-1.5 w-full font-mono" type="datetime-local" name="waktu_mulai" required />
                    </div>
                    <div class="w-full sm:w-auto">
                        <x-input-label for="waktu_selesai" :value="__('Waktu Selesai')" />
                        <x-text-input id="waktu_selesai" class="block mt-1.5 w-full font-mono" type="datetime-local" name="waktu_selesai" />
                    </div>
                    <div>
                        <x-primary-button type="submit">Tambah Sesi</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Tabel Sesi --}}
            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-ink-200 bg-ink-50/70 flex justify-between items-center">
                    <h3 class="font-bold font-display text-ink-950">Daftar Sesi ({{ $pengkaderan->sesis->count() }})</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[680px]">
                        <thead>
                            <tr class="bg-ink-100/80 border-b border-ink-200 text-xs font-semibold text-ink-600 uppercase tracking-wider">
                                <th class="p-4 w-12 text-center">No</th>
                                <th class="p-4">Sesi</th>
                                <th class="p-4">Waktu</th>
                                <th class="p-4 text-center">Kode Presensi</th>
                                <th class="p-4 text-center">Hadir</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($pengkaderan->sesis as $index => $sesi)
                                <tr class="hover:bg-ink-50 transition-colors">
                                    <td class="p-4 text-center text-ink-500 text-sm font-mono tabular-nums">{{ $index + 1 }}</td>
                                    <td class="p-4 font-semibold text-ink-950">{{ $sesi->nama_sesi }}</td>
                                    <td class="p-4 text-sm font-mono text-ink-700 tabular-nums">
                                        {{ \Carbon\Carbon::parse($sesi->waktu_mulai)->format('d M Y, H:i') }}
                                        @if($sesi->waktu_selesai)
                                            - {{ \Carbon\Carbon::parse($sesi->waktu_selesai)->format('H:i') }}
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="font-mono bg-ink-100 border border-ink-200 text-ink-900 px-2.5 py-1 rounded-lg font-bold tracking-wider text-xs">{{ $sesi->kode_absen }}</span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="px-2.5 py-0.5 bg-green-50 text-green-800 border border-green-200 rounded-full text-xs font-semibold tabular-nums">{{ $sesi->attendances->count() }} orang</span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <form action="{{ route('admin.pengkaderans.sesis.destroy', [$pengkaderan, $sesi]) }}" method="POST" onsubmit="return confirm('Hapus sesi ini? Semua data presensi sesi ini akan hilang!');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900 font-semibold text-xs bg-red-50 border border-red-200 hover:bg-red-100 px-3 py-1 rounded-lg transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-ink-500">Belum ada sesi yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
