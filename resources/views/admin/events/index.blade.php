<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-widest text-secondary-700 font-semibold">Presidium</p>
                <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                    {{ __('Kelola Kegiatan') }}
                </h1>
            </div>
            <a href="{{ route('admin.events.create') }}"
               class="px-4 py-2.5 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap text-center">
                + Tambah Kegiatan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[720px]">
                        <thead>
                            <tr class="bg-ink-100/80 border-b border-ink-200 text-xs font-semibold text-ink-600 uppercase tracking-wider">
                                <th class="p-4">Nama Kegiatan</th>
                                <th class="p-4">Tanggal &amp; Waktu</th>
                                <th class="p-4">Lokasi</th>
                                <th class="p-4">Kode Presensi</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($events as $event)
                            <tr class="hover:bg-ink-50 transition-colors">
                                <td class="p-4 font-semibold text-ink-950 text-sm">{{ $event->nama_kegiatan }}</td>
                                <td class="p-4 text-ink-700 text-sm tabular-nums">
                                    {{ \Carbon\Carbon::parse($event->waktu_pelaksanaan)->format('d M Y') }}<br>
                                    <span class="text-xs font-mono text-ink-500">{{ \Carbon\Carbon::parse($event->waktu_pelaksanaan)->format('H:i') }} WIB</span>
                                </td>
                                <td class="p-4 text-ink-700 text-sm">{{ $event->lokasi }}</td>
                                <td class="p-4">
                                    @if($event->kode_absen)
                                        <span class="font-mono bg-ink-100 border border-ink-200 text-ink-900 px-2.5 py-1 rounded-lg text-xs font-bold tracking-wider">{{ $event->kode_absen }}</span>
                                    @else
                                        <span class="text-xs text-ink-400">-</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if(\Carbon\Carbon::parse($event->waktu_pelaksanaan)->isPast())
                                        <span class="px-2.5 py-0.5 bg-ink-100 text-ink-700 border border-ink-200 rounded-full text-xs font-semibold">Selesai</span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-green-50 text-green-800 border border-green-200 rounded-full text-xs font-semibold">Akan Datang</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.events.show', $event) }}" class="text-secondary-800 hover:text-secondary-950 bg-secondary-50 border border-secondary-200 hover:bg-secondary-100 px-3 py-1 rounded-lg text-xs font-semibold transition whitespace-nowrap">Lihat Presensi</a>
                                        <a href="{{ route('admin.events.edit', $event) }}" class="text-primary-700 hover:text-primary-900 bg-primary-50 border border-primary-200 hover:bg-primary-100 px-3 py-1 rounded-lg text-xs font-semibold transition">Edit</a>
                                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900 bg-red-50 border border-red-200 hover:bg-red-100 px-3 py-1 rounded-lg text-xs font-semibold transition">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-ink-500">
                                    Belum ada kegiatan yang dijadwalkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
