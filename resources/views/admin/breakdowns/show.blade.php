<x-app-layout>
    <div class="max-w-7xl mx-auto w-full space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Detail Riwayat Kerusakan</p>
                    <h1 class="text-2xl font-black text-[#003366] mt-1">{{ $infrastructure->code_name }}</h1>
                    <p class="text-sm text-slate-500 mt-1">{{ $infrastructure->entity->name ?? '-' }} -
                        {{ ucfirst($infrastructure->category) }} / {{ $infrastructure->type }}</p>
                </div>
                <a href="{{ route('admin.breakdowns.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-bold">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Total Breakdown</p>
                <p class="text-3xl font-black text-red-600 mt-2">{{ $historyMetrics['total_breakdowns'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Terakhir Breakdown</p>
                <p class="text-lg font-black text-slate-700 mt-2">
                    {{ $historyMetrics['last_breakdown_at'] ? $historyMetrics['last_breakdown_at']->format('d M Y') : '-' }}
                </p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Status Alat Saat Ini</p>
                <p
                    class="text-lg font-black mt-2 {{ $infrastructure->status === 'available' ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ strtoupper($infrastructure->status) }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-sm font-black uppercase tracking-widest text-slate-600 mb-3">Katalog Kendala</h2>
            @if($historyMetrics['issue_catalog']->isEmpty())
                <p class="text-sm text-slate-400 italic">Belum ada katalog kendala.</p>
            @else
                <div class="flex flex-wrap gap-2">
                    @foreach($historyMetrics['issue_catalog'] as $issue)
                        <span
                            class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">{{ $issue }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                <h2 class="text-sm font-black uppercase tracking-widest text-slate-600">Riwayat Kejadian Breakdown</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Tanggal Lapor</th>
                            <th class="px-4 py-3">Kendala</th>
                            <th class="px-4 py-3">Tahap Pekerjaan</th>
                            <th class="px-4 py-3">PIC</th>
                            <th class="px-4 py-3">Tanggal Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($historyLogs as $history)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-600">
                                    {{ $history->created_at?->format('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $history->issue_detail }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700">
                                        {{ \App\Enums\RepairStatus::labelFor($history->repair_status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $history->vendor_pic ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $history->resolved_date ? \Carbon\Carbon::parse($history->resolved_date)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada riwayat breakdown
                                    untuk alat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
