<?php

namespace App\Http\Controllers\Master\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Use System
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
// Use Models
use App\Models\Keuangan\Saldo;
use App\Models\Keuangan\PaymentTransaction;
use App\Models\Keuangan\RiwayatPembayaran;
use App\Models\Pengaturan\WebSetting;
// Use Plugins

class SaldoController extends Controller
{
    public function renderSaldo(Request $request)
    {
        if ($request->ajax() || $request->has('draw')) {
            return $this->saldoDataTableJson($request);
        }

        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Saldo";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        // Calculate comprehensive statistics with 60-second caching
        $data['statistics'] = \Illuminate\Support\Facades\Cache::remember('finance_saldo_statistics', 60, function () {
            $allCounts = Saldo::selectRaw('COUNT(*) as total_all')
                ->selectRaw('SUM(CASE WHEN type = "Pemasukan" THEN 1 ELSE 0 END) as pemasukan_count')
                ->selectRaw('SUM(CASE WHEN type = "Pengeluaran" THEN 1 ELSE 0 END) as pengeluaran_count')
                ->first();

            $globalStats = Saldo::where('status', 'Sukses')
                ->selectRaw('SUM(CASE WHEN type = "Pemasukan" THEN amount ELSE 0 END) as total_pemasukan')
                ->selectRaw('SUM(CASE WHEN type = "Pengeluaran" THEN amount ELSE 0 END) as total_pengeluaran')
                ->first();

            $todayStats = Saldo::where('status', 'Sukses')
                ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
                ->selectRaw('COUNT(*) as total_transaksi')
                ->selectRaw('SUM(CASE WHEN type = "Pemasukan" THEN amount ELSE 0 END) as pemasukan_hari_ini')
                ->selectRaw('SUM(CASE WHEN type = "Pengeluaran" THEN amount ELSE 0 END) as pengeluaran_hari_ini')
                ->first();

            return [
                'total_records' => (int) ($allCounts->total_all ?? 0),
                'pemasukan_count' => (int) ($allCounts->pemasukan_count ?? 0),
                'pengeluaran_count' => (int) ($allCounts->pengeluaran_count ?? 0),
                'total_pemasukan' => $globalStats->total_pemasukan ?? 0,
                'total_pengeluaran' => $globalStats->total_pengeluaran ?? 0,
                'saldo_bersih' => ($globalStats->total_pemasukan ?? 0) - ($globalStats->total_pengeluaran ?? 0),
                'total_transaksi_hari_ini' => $todayStats->total_transaksi ?? 0,
                'pemasukan_hari_ini' => $todayStats->pemasukan_hari_ini ?? 0,
                'pengeluaran_hari_ini' => $todayStats->pengeluaran_hari_ini ?? 0,
                'total_pembayaran_mahasiswa' => PaymentTransaction::where('is_manual', true)
                    ->where('status', 'verified')
                    ->sum('paid_amount'),
                'pembayaran_mahasiswa_bulan_ini' => PaymentTransaction::where('is_manual', true)
                    ->where('status', 'verified')
                    ->whereMonth('created_at', Carbon::now('Asia/Jakarta')->month)
                    ->whereYear('created_at', Carbon::now('Asia/Jakarta')->year)
                    ->sum('paid_amount'),
                'jumlah_mahasiswa_bayar_hari_ini' => PaymentTransaction::where('is_manual', true)
                    ->where('status', 'verified')
                    ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
                    ->distinct('mahasiswa_id')
                    ->count('mahasiswa_id')
            ];
        });

        // Initial SSR slice (10 rows) for instant paint; DataTables handles further paging/filtering via AJAX
        $data['saldos'] = Saldo::with([
                'tagihan' => function($q) { $q->select('id', 'mahasiswa_id', 'code', 'desc'); },
                'tagihan.mahasiswa' => function($q) { $q->select('id', 'name', 'numb_nim'); },
                'createdBy' => function($q) { $q->select('id', 'name'); }
            ])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $data['totalSaldoRecords'] = $data['statistics']['total_records'] ?? Saldo::count();
        $data['recent_transactions'] = $data['saldos'];

        return view('master.keuangan.saldo-index', $data, compact('user'));
    }

    private function saldoDataTableJson(Request $request)
    {
        $baseQuery = Saldo::query();
        $recordsTotal = (clone $baseQuery)->count();

        if ($request->filled('type_filter')) {
            $baseQuery->where('type', $request->type_filter);
        }
        if ($request->filled('status_filter')) {
            $baseQuery->where('status', $request->status_filter);
        }

        $search = trim((string) data_get($request->input('search'), 'value', ''));
        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('transaction_code', 'like', "%{$search}%")
                  ->orWhere('source', 'like', "%{$search}%")
                  ->orWhere('desc', 'like', "%{$search}%")
                  ->orWhereHas('tagihan', function ($tq) use ($search) {
                      $tq->where('desc', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%")
                         ->orWhereHas('mahasiswa', function ($mq) use ($search) {
                             $mq->where('name', 'like', "%{$search}%")
                                ->orWhere('numb_nim', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $orderColIdx = (int) data_get($request->input('order'), '0.column', 0);
        $orderDir = strtolower((string) data_get($request->input('order'), '0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        if ($orderColIdx === 0) {
            $baseQuery->orderBy('created_at', $orderDir === 'asc' ? 'desc' : 'asc');
        } else {
            $colMap = [1 => 'code', 2 => 'type', 3 => 'created_at', 4 => 'amount', 5 => 'status'];
            $baseQuery->orderBy($colMap[$orderColIdx] ?? 'created_at', $orderDir);
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $query = $baseQuery->with([
            'tagihan' => function($q) { $q->select('id', 'mahasiswa_id', 'code', 'desc'); },
            'tagihan.mahasiswa' => function($q) { $q->select('id', 'name', 'numb_nim'); },
            'createdBy' => function($q) { $q->select('id', 'name'); }
        ]);

        $items = $length > 0 ? $query->skip($start)->take($length)->get() : $query->get();

        $rows = [];
        foreach ($items as $idx => $item) {
            $isIn = $item->type === 'Pemasukan';
            $kodeHtml = '<div class="d-flex flex-column"><span class="fw-bold">' . e($item->code) . '</span>'
                . ($item->transaction_code ? '<small class="text-muted"><i class="fas fa-barcode me-1"></i>' . e($item->transaction_code) . '</small>' : '')
                . '</div>';

            $tipeHtml = '<span class="badge rounded-pill ' . ($isIn ? 'bg-success text-white' : 'bg-warning text-dark') . '">' . e($item->type) . '</span>';

            $detailParts = '';
            if ($item->tagihan && $item->tagihan->mahasiswa) {
                $mhs = $item->tagihan->mahasiswa;
                $detailParts .= '<div class="d-flex align-items-center mb-1"><i class="fas fa-user text-primary me-2 w-15px text-center"></i><span class="fw-bold">' . e($mhs->name) . '</span></div>'
                    . '<div class="d-flex align-items-center mb-1"><i class="fas fa-id-card text-info me-2 w-15px text-center"></i><small class="text-muted">NIM: ' . e($mhs->numb_nim ?? $mhs->nim ?? '-') . '</small></div>'
                    . '<div class="d-flex align-items-center mb-1"><i class="fas fa-file-invoice text-success me-2 w-15px text-center"></i><small class="text-muted">' . e($item->tagihan->desc ?? ($item->tagihan->name ?? 'Tagihan')) . '</small></div>';
            } else {
                $detailParts .= '<div class="d-flex align-items-center mb-1"><i class="fas fa-building text-secondary me-2 w-15px text-center"></i><span class="fw-bold">' . e($item->source) . '</span></div>';
            }
            if ($item->desc) {
                $detailParts .= '<div class="d-flex align-items-start mt-1"><i class="fas fa-sticky-note text-warning me-2 mt-1 w-15px text-center"></i><small class="text-muted">' . e(Str::limit($item->desc, 50)) . '</small></div>';
            }
            $detailParts .= '<div class="d-flex align-items-center mt-2 pt-2 border-top border-light"><i class="fas fa-clock text-muted me-2 w-15px text-center"></i><small class="text-muted">' . ($item->created_at ? $item->created_at->format('d/m/Y H:i') : '-') . '</small></div>';
            $detailHtml = '<div class="d-flex flex-column">' . $detailParts . '</div>';

            $amountFormatted = ($isIn ? '+' : '-') . ' Rp ' . number_format($item->amount, 0, ',', '.');
            $amountHtml = '<div class="d-flex flex-column"><span class="fw-bold fs-6 ' . ($isIn ? 'text-success' : 'text-warning') . '">' . $amountFormatted . '</span></div>';

            $statusBadgeClass = $item->status === 'Sukses' ? 'bg-success text-white' : ($item->status === 'Pending' ? 'bg-warning text-dark' : 'bg-danger text-white');
            $statusIcon = $item->status === 'Sukses' ? 'fa-check' : ($item->status === 'Pending' ? 'fa-clock' : 'fa-times');
            $statusHtml = '<span class="badge rounded-pill ' . $statusBadgeClass . '"><i class="fas ' . $statusIcon . ' me-1"></i>' . e($item->status) . '</span>';

            $mhsText = ($item->tagihan && $item->tagihan->mahasiswa) ? ($item->tagihan->mahasiswa->name . ' (' . ($item->tagihan->mahasiswa->numb_nim ?? '-') . ')') : '-';
            $tagihanText = $item->tagihan ? ($item->tagihan->desc ?? $item->tagihan->code ?? '-') : '-';
            $actionHtml = '<div class="btn-group shadow-sm" role="group">'
                . '<button type="button" class="btn btn-sm btn-secondary btn-detail-saldo" title="Lihat Detail Saldo"'
                . ' data-code="' . e($item->code) . '" data-trx="' . e($item->transaction_code ?? '-') . '" data-type="' . e($item->type) . '"'
                . ' data-status="' . e($item->status) . '" data-amount="' . e(($isIn ? '+ ' : '- ') . 'Rp ' . number_format($item->amount, 0, ',', '.')) . '"'
                . ' data-source="' . e($item->source ?? '-') . '" data-mahasiswa="' . e($mhsText) . '" data-tagihan="' . e($tagihanText) . '"'
                . ' data-desc="' . e($item->desc ?? '-') . '" data-createdby="' . e($item->createdBy->name ?? 'Sistem') . '"'
                . ' data-createdat="' . e($item->created_at ? $item->created_at->format('d/m/Y H:i:s') : '-') . '"><i class="fas fa-eye"></i></button>'
                . '<button type="button" class="btn btn-sm btn-primary btn-edit-saldo" title="Edit Saldo"'
                . ' data-action="' . e(route('keuangan.saldo-update', $item->code)) . '" data-code="' . e($item->code) . '"'
                . ' data-type="' . e($item->type) . '" data-amount="' . e($item->amount) . '" data-source="' . e($item->source) . '"'
                . ' data-trx="' . e($item->transaction_code) . '" data-status="' . e($item->status) . '" data-desc="' . e($item->desc) . '"><i class="fas fa-edit"></i></button>'
                . '<button type="button" class="btn btn-sm btn-danger rounded-end" title="Hapus Saldo" data-delete-action="' . e(route('keuangan.saldo-delete', $item->code)) . '" onclick="confirmDelete(\'' . e($item->code) . '\', this.getAttribute(\'data-delete-action\'))"><i class="fas fa-trash"></i></button>'
                . '</div>';

            $rows[] = [
                $start + $idx + 1,
                $kodeHtml,
                $tipeHtml,
                $detailHtml,
                $amountHtml,
                $statusHtml,
                $actionHtml,
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $rows,
        ]);
    }

    public function handleSaldo(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'type' => 'required|in:Pemasukan,Pengeluaran',
                'amount' => 'required|numeric|min:0',
                'source' => 'required|string|max:255',
                'desc' => 'nullable|string',
                'tagihan_id' => 'nullable|exists:tagihan_kuliahs,id',
                'transaction_code' => 'required|string|max:255',
            ]);

            // Generate unique codes
            $code = 'SAL-' . Str::random(8);
            $transactionCode = $request->transaction_code ?? 'TRX-' . Str::random(12);
            
            // Create new Saldo
            Saldo::create([
                'code' => $code,
                'type' => $request->type,
                'status' => 'Pending',
                'amount' => $request->amount,
                'transaction_code' => $transactionCode,
                'source' => $request->source,
                'desc' => $request->desc,
                'tagihan_id' => $request->tagihan_id,
                'created_by' => Auth::id(),
            ]);

            DB::commit();
            \Illuminate\Support\Facades\Cache::forget('finance_saldo_statistics');
            return redirect()->back()->with('success', 'Saldo berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan Saldo: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateSaldo(Request $request, $code)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'type' => 'required|in:Pemasukan,Pengeluaran',
                'amount' => 'required|numeric|min:0',
                'source' => 'required|string|max:255',
                'desc' => 'nullable|string',
                'status' => 'required|in:Pending,Sukses,Gagal',
                'tagihan_id' => 'nullable|exists:tagihan_kuliahs,id',
                'transaction_code' => 'required|string|max:255',
            ]);

            $saldo = Saldo::where('code', $code)->firstOrFail();

            $saldo->update([
                'type' => $request->type,
                'amount' => $request->amount,
                'source' => $request->source,
                'desc' => $request->desc,
                'status' => $request->status,
                'tagihan_id' => $request->tagihan_id,
                'transaction_code' => $request->transaction_code,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();
            \Illuminate\Support\Facades\Cache::forget('finance_saldo_statistics');
            return redirect()->back()->with('success', 'Saldo berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui Saldo: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function deleteSaldo($code)
    {
        try {
            DB::beginTransaction();

            $saldo = Saldo::where('code', $code)->firstOrFail();

            // Check if saldo is already processed
            if ($saldo->status !== 'Pending') {
                return redirect()->back()->with('error', 'Tidak dapat menghapus Saldo yang sudah diproses');
            }

            $saldo->update([
                'deleted_by' => Auth::id()
            ]);
            $saldo->delete();

            DB::commit();
            \Illuminate\Support\Facades\Cache::forget('finance_saldo_statistics');
            return redirect()->back()->with('success', 'Saldo berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Saldo: ' . $e->getMessage());
        }
    }
}
