<x-app-layout>
    <div class="min-h-screen bg-slate-50 pt-8 pb-16">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 space-y-6 animate-fade-up"
             x-data="{
                 showReportModal: false,
                 showUpdateModal: false,
                 selectedAsset: null,
                 selectedLogId: null,
                 currentStatus: '',
                 logDates: {}
             }">

            <template x-teleport="body">
                <div x-show="showReportModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" x-transition style="display: none;">
                    <div @click.away="showReportModal = false" class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-100">
                        <div class="bg-red-50 p-6 border-b border-red-100 flex items-center gap-4">
                            <div class="w-12 h-12 bg-white text-red-600 rounded-full flex items-center justify-center text-xl shadow-sm"><i class="fas fa-tools"></i></div>
                            <div>
                                <h2 class="text-lg font-bold text-red-700 tracking-tight">Lapor Kerusakan Alat</h2>
                                <p class="text-xs font-semibold text-red-500 mt-0.5" x-text="selectedAsset ? selectedAsset.code : ''"></p>
                            </div>
                        </div>
                        <form action="{{ route('admin.breakdowns.store') }}" method="POST" class="p-6 space-y-5">
                            @csrf
                            <input type="hidden" name="infrastructure_id" :value="selectedAsset ? selectedAsset.id : ''">

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Detail Kerusakan / Kendala</label>
                                <textarea name="issue_detail" rows="3" class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:ring-red-500 focus:border-red-500 transition-all placeholder:text-slate-400" placeholder="Jelaskan kendala yang terjadi..." required></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">PIC / Vendor Pekerja</label>
                                <input type="text" name="vendor_pic" class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-medium focus:ring-red-500 focus:border-red-500 transition-all" placeholder="Nama petugas atau vendor..." required>
                            </div>

                            <div class="pt-2 flex gap-3">
                                <button type="button" @click="showReportModal = false" class="flex-1 py-3 bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 rounded-xl text-sm font-bold transition-all">Batal</button>
                                <button type="submit" class="flex-1 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold transition-all shadow-md shadow-red-200">Laporkan Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <template x-teleport="body">
                <div x-show="showUpdateModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" x-transition style="display: none;">
                    <div @click.away="showUpdateModal = false" class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full overflow-hidden border border-slate-100 max-h-[90vh] flex flex-col">
                        <div class="bg-[#003366] p-6 border-b border-[#002244] flex items-center justify-between text-white shrink-0">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-xl backdrop-blur-md"><i class="fas fa-tasks"></i></div>
                                <div>
                                    <h2 class="text-lg font-bold tracking-tight">Update Progres Pekerjaan</h2>
                                    <p class="text-xs font-medium text-blue-200 mt-0.5" x-text="selectedAsset ? selectedAsset.code : ''"></p>
                                </div>
                            </div>
                            <button @click="showUpdateModal = false" type="button" class="w-8 h-8 rounded-full bg-white/10 hover:bg-red-500 flex items-center justify-center transition-colors"><i class="fas fa-times"></i></button>
                        </div>

                        <form :action="`/admin/breakdowns/${selectedLogId}`" method="POST" enctype="multipart/form-data" class="p-6 space-y-6 overflow-y-auto">
                            @csrf @method('PUT')

                            <div class="bg-blue-50/50 p-5 rounded-xl border border-blue-100">
                                <label class="block text-xs font-bold text-[#003366] uppercase tracking-wide mb-3">Status Tahap Pekerjaan Terkini</label>
                                <select name="repair_status" x-model="currentStatus" class="w-full bg-white border-blue-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-[#003366] focus:border-[#003366] transition-all" required>
                                    @include('partials.repair-status-options', ['selected' => '', 'includeReported' => true])
                                </select>
                            </div>

                            <div>
                                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wide mb-4 border-b border-slate-100 pb-2">Timeline Pelaksanaan</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Trouble Shoot</label>
                                        <input type="date" name="troubleshoot_date" :value="logDates.troubleshoot_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Berita Acara</label>
                                        <input type="date" name="ba_date" :value="logDates.ba_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Work Order</label>
                                        <input type="date" name="work_order_date" :value="logDates.work_order_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl PR / PO</label>
                                        <input type="date" name="pr_po_date" :value="logDates.pr_po_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Spare Part On Site</label>
                                        <input type="date" name="sparepart_date" :value="logDates.sparepart_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Mulai Pekerjaan</label>
                                        <input type="date" name="start_work_date" :value="logDates.start_work_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-semibold text-slate-500">Tgl Com Test</label>
                                        <input type="date" name="com_test_date" :value="logDates.com_test_date" class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#0055a4]">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[11px] font-bold text-emerald-600">Tgl Selesai (Ready)</label>
                                        <input type="date" name="resolved_date" :value="logDates.resolved_date" class="w-full bg-emerald-50 border-emerald-200 rounded-lg text-sm text-emerald-700 focus:ring-emerald-500">
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-100 pt-5">
                                <label class="block text-xs font-bold text-slate-600 mb-2">Lampiran Bukti Pekerjaan <span class="text-slate-400 font-normal">(Opsional, Maks 5MB)</span></label>
                                <input type="file" name="document_proof" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#003366] hover:file:bg-blue-100 transition-all cursor-pointer bg-white border border-slate-200 rounded-xl p-1.5">
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full py-3.5 bg-[#003366] hover:bg-[#002244] text-white rounded-xl text-sm font-bold tracking-wide transition-all shadow-lg shadow-blue-900/20">Simpan Pembaruan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-gradient-to-b from-[#003366] to-[#0055a4]"></div>
                <div class="flex items-center gap-4 pl-4">
                    <div class="w-12 h-12 bg-blue-50 text-[#0055a4] rounded-xl flex items-center justify-center text-xl border border-blue-100">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-[#003366] tracking-tight">Laporan Kesiapan Alat</h1>
                        <p class="text-xs font-medium text-slate-500 mt-1">Panel Kendali Tindak Lanjut Operator</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-6 py-4 rounded-xl text-sm font-medium flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-500 text-lg"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('info'))
                <div class="bg-blue-50 text-blue-800 border border-blue-200 px-6 py-4 rounded-xl text-sm font-medium flex items-center gap-3">
                    <i class="fas fa-circle-info text-blue-500 text-lg"></i> {{ session('info') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                <th class="px-4 py-4 font-semibold text-center w-14">No</th>
                                <th class="px-4 py-4 font-semibold">Infrastruktur / Alat</th>
                                <th class="px-4 py-4 font-semibold text-center w-28">Status</th>
                                <th class="px-4 py-4 font-semibold">Ringkasan Kendala</th>
                                <th class="px-4 py-4 font-semibold text-center">Riwayat BD</th>
                                <th class="px-4 py-4 font-semibold text-center w-56">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($infrastructures as $index => $item)
                                @php
                                    $isBroken = $item->status === 'breakdown';
                                    $activeLog = $isBroken ? ($activeBreakdowns[$item->id] ?? null) : null;
                                    $history = $historySummaries[$item->id] ?? null;
                                    $latestHistoryLog = $latestHistoryLogs[$item->id] ?? null;
                                @endphp
                                <tr class="hover:bg-slate-50 transition-colors {{ $isBroken ? 'bg-red-50/30' : '' }}">
                                    <td class="px-4 py-4 text-center text-slate-400 font-medium">{{ $index + 1 }}</td>

                                    <td class="px-4 py-4">
                                        <div class="font-bold text-[#003366]">{{ $item->code_name }}</div>
                                        <div class="text-[11px] text-slate-400 mt-1">{{ ucfirst($item->category) }} - {{ $item->type }}</div>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        @if(!$isBroken)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700">Ready</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 animate-pulse">BD</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        @if($activeLog)
                                            <div class="text-slate-700 font-medium max-w-xs line-clamp-2" title="{{ $activeLog->issue_detail }}">
                                                {{ $activeLog->issue_detail }}
                                            </div>
                                            <div class="text-[10px] text-slate-400 mt-0.5">Dilaporkan: {{ $activeLog->created_at->format('d M Y') }}</div>
                                        @else
                                            <span class="text-slate-300 italic">Tidak ada kendala aktif</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <div class="text-sm font-bold text-slate-700">{{ $history->total_breakdowns ?? 0 }}x</div>
                                        <div class="text-[10px] text-slate-400 mt-1">
                                            {{ !empty($history?->last_breakdown_at) ? \Carbon\Carbon::parse($history->last_breakdown_at)->format('d M Y') : '-' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        @if(!$isBroken)
                                            <div class="flex items-center justify-center gap-2">
                                                <button @click="selectedAsset = {id: '{{ $item->id }}', code: '{{ $item->code_name }}'}; showReportModal = true"
                                                        class="inline-flex items-center gap-1.5 bg-white border border-slate-200 text-red-600 hover:bg-red-50 hover:border-red-200 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">
                                                    <i class="fas fa-exclamation-circle text-[10px]"></i> Lapor
                                                </button>
                                                @if($latestHistoryLog)
                                                    <a href="{{ route('admin.breakdowns.show', $latestHistoryLog->id) }}"
                                                       class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-100 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">
                                                        <i class="fas fa-file-lines text-[10px]"></i> Detail
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            @if($activeLog)
                                                <div class="flex items-center justify-center gap-2">
                                                    <button @click="
                                                            selectedAsset = {id: '{{ $item->id }}', code: '{{ $item->code_name }}'};
                                                            selectedLogId = '{{ $activeLog->id }}';
                                                            currentStatus = '{{ $activeLog->repair_status }}';
                                                            logDates = {
                                                                troubleshoot_date: '{{ $activeLog->troubleshoot_date }}',
                                                                ba_date: '{{ $activeLog->ba_date }}',
                                                                work_order_date: '{{ $activeLog->work_order_date }}',
                                                                pr_po_date: '{{ $activeLog->pr_po_date }}',
                                                                sparepart_date: '{{ $activeLog->sparepart_date }}',
                                                                start_work_date: '{{ $activeLog->start_work_date }}',
                                                                com_test_date: '{{ $activeLog->com_test_date }}',
                                                                resolved_date: '{{ $activeLog->resolved_date }}'
                                                            };
                                                            showUpdateModal = true;
                                                        "
                                                        class="inline-flex items-center gap-1.5 bg-[#003366] hover:bg-[#002244] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">
                                                        <i class="fas fa-edit text-[10px]"></i> Update
                                                    </button>

                                                    <a href="{{ route('admin.breakdowns.show', $activeLog->id) }}"
                                                       class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-100 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-sm">
                                                        <i class="fas fa-file-lines text-[10px]"></i> Detail
                                                    </a>

                                                    @if($activeLog->document_proof)
                                                        <a href="{{ asset('storage/'.$activeLog->document_proof) }}" target="_blank" class="w-8 h-8 bg-slate-50 text-slate-600 rounded-lg flex items-center justify-center border border-slate-200 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-all" title="Lihat Lampiran">
                                                            <i class="fas fa-paperclip text-sm"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-slate-300 italic">-</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
