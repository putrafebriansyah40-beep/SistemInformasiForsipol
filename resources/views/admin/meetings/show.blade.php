<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.meetings.index') }}" class="text-ink-400 hover:text-ink-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="font-bold font-display text-xl text-ink-950 leading-tight">
                Rekap Kehadiran Rapat
            </h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Info Rapat --}}
            <div class="rounded-2xl bg-ink-950 text-white p-6 sm:p-8 border border-white/10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6">
                    <div class="min-w-0">
                        <p class="font-mono text-xs uppercase tracking-widest text-primary-300 mb-1.5">Detail Rapat</p>
                        <h2 class="text-xl sm:text-2xl font-bold font-display mb-1 break-words">{{ $meeting->nama_rapat }}</h2>
                        <p class="text-ink-300 text-xs sm:text-sm break-words">{{ \Carbon\Carbon::parse($meeting->waktu_rapat)->format('l, d M Y - H:i') }} WIB • {{ $meeting->lokasi ?? 'Lokasi tidak ditentukan' }}</p>
                    </div>

                    <div class="bg-white/[0.08] rounded-xl p-4 border border-white/15 text-center sm:min-w-[200px] shrink-0">
                        <p class="text-[11px] font-mono text-ink-300 uppercase tracking-widest mb-1">Kode Presensi</p>
                        <p class="text-2xl sm:text-3xl font-mono font-bold tracking-widest text-secondary-300">{{ $meeting->kode_absen }}</p>
                    </div>
                </div>

                @if($meeting->agenda)
                <div class="mt-6 pt-4 border-t border-white/15">
                    <p class="text-xs font-mono text-ink-400 uppercase tracking-wider mb-1.5">Agenda / Catatan</p>
                    <p class="text-sm text-ink-200 leading-relaxed">{{ $meeting->agenda }}</p>
                </div>
                @endif
            </div>

            {{-- Tabel Kehadiran --}}
            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-ink-200 flex justify-between items-center bg-ink-50/70">
                    <h3 class="font-bold font-display text-ink-950">Daftar Hadir ({{ $meeting->attendances->count() }} Anggota)</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-ink-100/80 border-b border-ink-200 text-xs font-semibold text-ink-600 uppercase tracking-wider">
                                <th class="p-4 w-12 text-center">No</th>
                                <th class="p-4">Anggota</th>
                                <th class="p-4">Waktu Presensi</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($meeting->attendances as $index => $attendance)
                                <tr class="hover:bg-ink-50 transition-colors">
                                    <td class="p-4 text-center text-ink-500 text-sm font-mono tabular-nums">{{ $index + 1 }}</td>
                                    <td class="p-4">
                                        <p class="font-semibold text-ink-950">{{ $attendance->user->name }}</p>
                                        <p class="text-xs text-ink-500">{{ $attendance->user->departemen ?? 'Belum ada departemen' }} • {{ $attendance->user->jabatan ?? 'Anggota' }}</p>
                                    </td>
                                    <td class="p-4 text-sm font-mono text-ink-700 tabular-nums">
                                        {{ $attendance->created_at->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-800 border border-green-200">
                                            Hadir
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-ink-500">
                                        Belum ada anggota yang melakukan presensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
