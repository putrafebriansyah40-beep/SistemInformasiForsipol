<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-widest text-secondary-700 font-semibold">Presidium</p>
                <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                    {{ __('Kelola Pengkaderan') }}
                </h1>
            </div>
            <a href="{{ route('admin.pengkaderans.create') }}"
               class="px-4 py-2.5 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap text-center">
                + Tambah Pengkaderan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="bg-ink-100/80 border-b border-ink-200 text-xs font-semibold text-ink-600 uppercase tracking-wider">
                                <th class="p-4">Nama Pengkaderan</th>
                                <th class="p-4">Lokasi</th>
                                <th class="p-4">Jumlah Sesi</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($pengkaderans as $pengkaderan)
                            <tr class="hover:bg-ink-50 transition-colors">
                                <td class="p-4 font-semibold text-ink-950 text-sm">{{ $pengkaderan->nama_pengkaderan }}</td>
                                <td class="p-4 text-ink-700 text-sm">{{ $pengkaderan->lokasi ?? '-' }}</td>
                                <td class="p-4 font-mono font-semibold text-primary-700 text-sm tabular-nums">{{ $pengkaderan->sesis->count() ?? 0 }} Sesi</td>
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.pengkaderans.show', $pengkaderan) }}" class="text-secondary-800 hover:text-secondary-950 bg-secondary-50 border border-secondary-200 hover:bg-secondary-100 px-3 py-1 rounded-lg text-xs font-semibold transition whitespace-nowrap">Kelola Sesi &amp; Presensi</a>
                                        <a href="{{ route('admin.pengkaderans.edit', $pengkaderan) }}" class="text-primary-700 hover:text-primary-900 bg-primary-50 border border-primary-200 hover:bg-primary-100 px-3 py-1 rounded-lg text-xs font-semibold transition">Edit</a>
                                        <form action="{{ route('admin.pengkaderans.destroy', $pengkaderan) }}" method="POST" onsubmit="return confirm('Hapus Pengkaderan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900 bg-red-50 border border-red-200 hover:bg-red-100 px-3 py-1 rounded-lg text-xs font-semibold transition">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-10 text-center text-ink-500">
                                    Belum ada pengkaderan yang dijadwalkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $pengkaderans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
