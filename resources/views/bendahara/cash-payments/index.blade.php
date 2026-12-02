<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-widest text-primary-700 font-semibold">Bendahara</p>
                <h1 class="font-bold font-display text-xl sm:text-2xl text-ink-950 leading-tight mt-0.5">
                    Manajemen Uang Kas
                </h1>
            </div>
            <a href="{{ route('bendahara.cash-payments.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition-colors w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                <span>Catat Pembayaran</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3.5 rounded-xl text-sm flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-green-700 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Filter --}}
            <div class="operate-card rounded-2xl p-5 sm:p-6">
                <form method="GET" action="{{ route('bendahara.cash-payments.index') }}" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="text-xs font-semibold text-ink-600 uppercase tracking-wider">Tahun</label>
                        <select name="tahun" class="mt-1.5 block rounded-xl border-ink-300 text-sm font-mono focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20">
                            @for($y = now()->year; $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-ink-600 uppercase tracking-wider">Bulan</label>
                        <select name="bulan" class="mt-1.5 block rounded-xl border-ink-300 text-sm focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20">
                            <option value="">Semua Bulan</option>
                            @foreach($bulanNames as $key => $name)
                                <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-ink-900 text-white text-sm font-semibold rounded-xl hover:bg-ink-800 transition-colors">
                        Filter
                    </button>
                </form>
            </div>

            {{-- Tabel Pembayaran --}}
            <div class="operate-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-ink-200">
                        <thead class="bg-ink-100/80">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Anggota</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Bulan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Tahun</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Tgl Bayar</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-ink-600 uppercase tracking-wider">Dicatat Oleh</th>
                                <th class="px-6 py-3.5 text-right text-xs font-semibold text-ink-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-ink-100">
                            @forelse($payments as $payment)
                                <tr class="hover:bg-ink-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-ink-950">{{ $payment->user->name }}</div>
                                        <div class="text-xs text-ink-500">{{ $payment->user->departemen ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-ink-700">{{ $payment->nama_bulan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ink-700 tabular-nums">{{ $payment->tahun }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-semibold text-ink-950 tabular-nums">Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                            {{ $payment->status === 'Lunas' ? 'bg-green-50 text-green-800 border-green-200' : ($payment->status === 'Menunggu Konfirmasi' ? 'bg-secondary-50 text-secondary-800 border-secondary-200' : 'bg-red-50 text-red-800 border-red-200') }}">
                                            {{ $payment->status }}
                                        </span>
                                        @if($payment->bukti_transfer)
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $payment->bukti_transfer) }}" target="_blank" class="text-xs font-medium text-primary-700 hover:underline">
                                                    Lihat Bukti
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ink-600 tabular-nums">
                                        {{ $payment->tanggal_bayar ? $payment->tanggal_bayar->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-ink-600">
                                        {{ $payment->recorder->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                        @if($payment->status === 'Menunggu Konfirmasi')
                                            <form method="POST" action="{{ route('bendahara.cash-payments.approve', $payment) }}" class="inline">
                                                @csrf @method('PUT')
                                                <button type="submit" class="text-green-700 hover:text-green-900 font-semibold">Konfirmasi</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('bendahara.cash-payments.edit', $payment) }}"
                                           class="text-primary-700 hover:text-primary-900 font-semibold">Edit</a>
                                        <form method="POST" action="{{ route('bendahara.cash-payments.destroy', $payment) }}" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-ink-500">
                                        <svg class="w-10 h-10 mx-auto text-ink-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Belum ada data pembayaran kas.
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
