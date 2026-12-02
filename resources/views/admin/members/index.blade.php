<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Presidium</p>
                <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                    {{ __('Manajemen Anggota') }}
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.members.export', ['tab' => $tab]) }}"
                   class="px-4 py-2 bg-white border border-ink-300 text-ink-800 rounded-xl hover:bg-ink-100 transition-colors flex items-center gap-1.5 text-xs sm:text-sm font-semibold whitespace-nowrap">
                    <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('admin.members.create') }}"
                   class="px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors text-xs sm:text-sm font-semibold whitespace-nowrap">
                    + Tambah Anggota
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Tabs -->
            <div class="mb-6 inline-flex space-x-1 bg-white p-1 rounded-xl border border-ink-200 w-full sm:w-auto sm:min-w-[340px]">
                <a href="{{ route('admin.members.index', ['tab' => 'anggota_penuh']) }}"
                   class="flex-1 flex items-center justify-center py-2 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-colors {{ $tab === 'anggota_penuh' ? 'bg-primary-600 text-white' : 'text-ink-600 hover:text-ink-900 hover:bg-ink-100' }}">
                    Anggota Penuh
                </a>
                <a href="{{ route('admin.members.index', ['tab' => 'calon_anggota']) }}"
                   class="flex-1 flex items-center justify-center py-2 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-colors {{ $tab === 'calon_anggota' ? 'bg-primary-600 text-white' : 'text-ink-600 hover:text-ink-900 hover:bg-ink-100' }}">
                    Calon Anggota
                </a>
            </div>

            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-ink-100/80 border-b border-ink-200 text-xs font-semibold text-ink-600 uppercase tracking-wider">
                                <th class="p-4">Nama Lengkap</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">No. WhatsApp</th>
                                <th class="p-4">Kaderisasi &amp; Status</th>
                                <th class="p-4">Departemen</th>
                                <th class="p-4">Jabatan</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($members as $member)
                            <tr class="hover:bg-ink-50 transition-colors">
                                <td class="p-4 font-semibold text-ink-950 text-sm whitespace-nowrap">{{ $member->name }}</td>
                                <td class="p-4 text-ink-600 text-sm whitespace-nowrap">{{ $member->email }}</td>
                                <td class="p-4">
                                    @if($member->no_whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $member->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
                                           class="text-green-700 hover:text-green-900 inline-flex items-center gap-1.5 text-sm font-mono whitespace-nowrap">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 3.825 0 6.938 3.112 6.938 6.937 0 3.824-3.113 6.938-6.938 6.938z"/></svg>
                                            <span>{{ $member->no_whatsapp }}</span>
                                        </a>
                                    @else
                                        <span class="text-ink-400 italic text-sm">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-1 mb-1.5">
                                        @if($member->role !== 'calon_anggota')
                                            <span class="text-[11px] bg-green-50 text-green-800 border border-green-200 px-2 py-0.5 rounded font-medium">Lulus Kaderisasi</span>
                                        @else
                                            @if($member->lulus_simba) <span class="text-[11px] bg-green-50 text-green-800 border border-green-200 px-1.5 py-0.5 rounded">SIMBA</span> @endif
                                            @if($member->lulus_panda) <span class="text-[11px] bg-green-50 text-green-800 border border-green-200 px-1.5 py-0.5 rounded">PANDA</span> @endif
                                            @if($member->lulus_imt) <span class="text-[11px] bg-green-50 text-green-800 border border-green-200 px-1.5 py-0.5 rounded">IMT</span> @endif
                                            @if($member->lulus_mukhayyam) <span class="text-[11px] bg-green-50 text-green-800 border border-green-200 px-1.5 py-0.5 rounded">Mukhayyam</span> @endif
                                            @if(!$member->lulus_simba && !$member->lulus_panda && !$member->lulus_imt && !$member->lulus_mukhayyam)
                                                <span class="text-[11px] text-ink-400 italic">Belum ada pengkaderan</span>
                                            @endif
                                        @endif
                                    </div>
                                    @if($member->role === 'calon_anggota')
                                        <span class="inline-block text-[11px] bg-secondary-50 text-secondary-800 border border-secondary-200 font-semibold px-2.5 py-0.5 rounded-full">Calon Anggota</span>
                                    @else
                                        <span class="inline-block text-[11px] bg-primary-50 text-primary-800 border border-primary-200 font-semibold px-2.5 py-0.5 rounded-full">
                                            @if($member->role === 'member')
                                                Anggota Aktif
                                            @elseif($member->role === 'admin')
                                                Presidium
                                            @else
                                                {{ ucfirst($member->role) }}
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-ink-700 text-sm whitespace-nowrap">{{ $member->departemen ?? '-' }}</td>
                                <td class="p-4 text-ink-700 text-sm whitespace-nowrap">{{ $member->jabatan ?? '-' }}</td>
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.members.edit', $member) }}" class="text-primary-700 hover:text-primary-900 bg-primary-50 border border-primary-200 hover:bg-primary-100 px-3 py-1 rounded-lg text-xs font-semibold transition whitespace-nowrap">Edit</a>
                                        <form action="{{ route('admin.members.destroy', $member) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900 bg-red-50 border border-red-200 hover:bg-red-100 px-3 py-1 rounded-lg text-xs font-semibold transition whitespace-nowrap">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="p-10 text-center text-ink-500">
                                    Belum ada anggota yang terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $members->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
