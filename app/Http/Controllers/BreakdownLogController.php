<?php

namespace App\Http\Controllers;

use App\Enums\RepairStatus;
use App\Models\BreakdownLog;
use App\Models\Infrastructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BreakdownLogController extends Controller
{
    public function index()
    {
        $user = request()->user();

        // JIKA YANG LOGIN ADALAH SUPERADMIN (TAMPILAN RIWAYAT LOG GLOBAL)
        if ($user->role === 'superadmin') {
            $logs = BreakdownLog::with(['infrastructure.entity'])->latest()->get();
            return view('admin.breakdowns.index_admin', compact('logs'));
        }

        // JIKA YANG LOGIN ADALAH OPERATOR (TAMPILAN EXCEL KESIAPAN ALAT)
        else {
            $infrastructures = Infrastructure::with('entity')
                ->where('entity_id', $user->entity_id)
                ->get();

            // Ambil log yang belum 'resolved' (selesai) untuk cabang tersebut
            $activeBreakdowns = BreakdownLog::where('repair_status', '!=', RepairStatus::Resolved->value)
                ->whereHas('infrastructure', function ($q) use ($user) {
                    $q->where('entity_id', $user->entity_id);
                })
                ->get()
                ->keyBy('infrastructure_id');

            $historySummaries = BreakdownLog::selectRaw('infrastructure_id, COUNT(*) as total_breakdowns, MAX(created_at) as last_breakdown_at')
                ->whereHas('infrastructure', function ($q) use ($user) {
                    $q->where('entity_id', $user->entity_id);
                })
                ->groupBy('infrastructure_id')
                ->get()
                ->keyBy('infrastructure_id');

            $latestHistoryLogs = BreakdownLog::whereHas('infrastructure', function ($q) use ($user) {
                $q->where('entity_id', $user->entity_id);
            })
                ->latest()
                ->get()
                ->groupBy('infrastructure_id')
                ->map(fn($logs) => $logs->first());

            return view('admin.breakdowns.index_operator', compact('infrastructures', 'activeBreakdowns', 'historySummaries', 'latestHistoryLogs'));
        }
    }

    /**
     * Form terpisah tidak dipakai; pelaporan dilakukan dari daftar alat (operator) atau pemantauan global (superadmin).
     */
    public function create()
    {
        return redirect()
            ->route('admin.breakdowns.index')
            ->with('info', 'Buat laporan baru dari tabel alat pada halaman ini (tombol Lapor) atau hubungi operator cabang terkait.');
    }

    /**
     * Edit legacy dialihkan ke halaman detail riwayat.
     */
    public function edit($id)
    {
        return redirect()->route('admin.breakdowns.show', $id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'infrastructure_id' => 'required|exists:infrastructures,id',
            'issue_detail' => 'required|string',
            'vendor_pic' => 'required|string',
        ]);

        $infrastructure = Infrastructure::findOrFail($request->infrastructure_id);
        $this->authorizeInfrastructureAccess($infrastructure);

        // 1. Catat ke Log Kerusakan (Tahap awal: troubleshooting)
        BreakdownLog::create([
            'infrastructure_id' => $infrastructure->id,
            'issue_detail' => $request->issue_detail,
            'repair_status' => RepairStatus::Troubleshooting->value,
            'vendor_pic' => $request->vendor_pic,
        ]);

        // 2. Ubah status alat menjadi breakdown
        $infrastructure->update(['status' => 'breakdown']);

        return redirect()->back()->with('success', 'Laporan kerusakan berhasil dicatat. Status alat kini Breakdown.');
    }

    public function update(Request $request, $id)
    {
        $log = BreakdownLog::findOrFail($id);
        $this->authorizeBreakdownLogAccess($log);

        // 1. Validasi Inputan (Status, File Bukti Opsional, dan Tanggal-tanggal)
        $request->validate([
            'repair_status'     => ['required', 'string', Rule::in(RepairStatus::allowedValues())],
            'document_proof'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // Maks 5MB
            'troubleshoot_date' => 'nullable|date',
            'ba_date'           => 'nullable|date',
            'work_order_date'   => 'nullable|date',
            'pr_po_date'        => 'nullable|date',
            'sparepart_date'    => 'nullable|date',
            'start_work_date'   => 'nullable|date',
            'com_test_date'     => 'nullable|date',
            'resolved_date'     => 'nullable|date',
        ]);

        // 2. Ambil semua request data kecuali token form
        $dataToUpdate = $request->except(['_token', '_method']);

        // 3. Logika Upload Bukti Fisik
        if ($request->hasFile('document_proof')) {
            // Hapus file lama dari storage jika sebelumnya sudah pernah upload
            if ($log->document_proof) {
                Storage::disk('public')->delete($log->document_proof);
            }
            // Simpan file baru ke folder public/assets/proofs
            $dataToUpdate['document_proof'] = $request->file('document_proof')->store('assets/proofs', 'public');
        }

        // 4. Update data ke database (Status dan Deretan Tanggal)
        $log->update($dataToUpdate);

        // 5. Jika status perbaikan "resolved", kembalikan status alat jadi "available"
        if ($request->repair_status === RepairStatus::Resolved->value) {
            $log->infrastructure->update(['status' => 'available']);
            return redirect()->back()->with('success', 'Pekerjaan selesai! Alat telah kembali beroperasi (Ready).');
        } else {
            $log->infrastructure->update(['status' => 'breakdown']);
        }

        return redirect()->back()->with('success', 'Status progres & data tanggal berhasil diperbarui.');
    }

    public function show($id)
    {
        $log = BreakdownLog::with('infrastructure.entity')->findOrFail($id);
        $this->authorizeBreakdownLogAccess($log);

        $infrastructure = $log->infrastructure;
        $historyLogs = BreakdownLog::where('infrastructure_id', $infrastructure->id)
            ->latest()
            ->get();

        $historyMetrics = [
            'total_breakdowns' => $historyLogs->count(),
            'last_breakdown_at' => optional($historyLogs->first())->created_at,
            'issue_catalog' => $historyLogs
                ->pluck('issue_detail')
                ->filter()
                ->map(fn($issue) => trim($issue))
                ->unique()
                ->values(),
        ];

        return view('admin.breakdowns.show', compact('log', 'infrastructure', 'historyLogs', 'historyMetrics'));
    }

    public function destroy($id)
    {
        $log = BreakdownLog::findOrFail($id);
        $this->authorizeBreakdownLogAccess($log);

        // Bersihkan file bukti di storage agar tidak memenuhi harddisk server
        if ($log->document_proof) {
            Storage::disk('public')->delete($log->document_proof);
        }

        // Kembalikan status alat jadi available sebelum log dihapus
        $log->infrastructure->update(['status' => 'available']);

        // Hapus laporan
        $log->delete();

        return redirect()->back()->with('success', 'Laporan beserta lampirannya berhasil dihapus dan status alat dikembalikan ke Ready.');
    }

    private function authorizeInfrastructureAccess(Infrastructure $infrastructure): void
    {
        $user = request()->user();

        if ($user->role !== 'superadmin' && $infrastructure->entity_id !== $user->entity_id) {
            abort(403, 'Akses ditolak untuk infrastruktur ini.');
        }
    }

    private function authorizeBreakdownLogAccess(BreakdownLog $log): void
    {
        $infrastructure = $log->infrastructure ?: Infrastructure::find($log->infrastructure_id);
        abort_if(!$infrastructure, 404, 'Infrastruktur tidak ditemukan.');
        $this->authorizeInfrastructureAccess($infrastructure);
    }
}
