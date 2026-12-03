<?php

namespace App\Http\Controllers\Master\Pengaturan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Use System
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// Use Models
use App\Models\Pengaturan\LogAktivitas;
use App\Models\Pengaturan\WebSetting;
use App\Models\User;
use App\Models\Mahasantri;
use App\Models\Dosen;
use App\Models\PMB\Pendaftar;
// Use Plugins

class LogAktivitasController extends Controller
{
    private function applyNoiseFilter($query, Request $request)
    {
        if (!$request->boolean('include_noise')) {
            $query->where(function ($q) {
                $q->whereNull('model_type')
                  ->orWhereNotIn('model_type', [
                      'App\\Models\\Keuangan\\PaymentReceipt',
                      'App\\Models\\Keuangan\\RiwayatPembayaran',
                  ]);
            });
        }

        return $query;
    }

    private function findMatchingUserIdsByType(string $term): array
    {
        $like = '%' . trim($term) . '%';

        return [
            'user' => User::where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('username', 'like', $like)
                  ->orWhere('email', 'like', $like);
            })->pluck('id')->all(),
            'dosen' => Dosen::where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('username', 'like', $like)
                  ->orWhere('email', 'like', $like);
            })->pluck('id')->all(),
            'mahasiswa' => Mahasantri::where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('username', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('numb_nim', 'like', $like);
            })->pluck('id')->all(),
            'pendaftar' => Pendaftar::where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('numb_reg', 'like', $like);
            })->pluck('id')->all(),
        ];
    }

    private function applyMatchedUsersWhere($query, array $idsByType): void
    {
        $hasAny = false;
        foreach ($idsByType as $ids) {
            if (!empty($ids)) {
                $hasAny = true;
                break;
            }
        }

        if (!$hasAny) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where(function ($sub) use ($idsByType) {
            $first = true;
            foreach ($idsByType as $type => $ids) {
                if (empty($ids)) {
                    continue;
                }
                if ($first) {
                    $sub->where(function ($q) use ($type, $ids) {
                        $q->where('user_type', $type)->whereIn('user_id', $ids);
                    });
                    $first = false;
                } else {
                    $sub->orWhere(function ($q) use ($type, $ids) {
                        $q->where('user_type', $type)->whereIn('user_id', $ids);
                    });
                }
            }
        });
    }

    private function populateLogSummaryData(array &$data, $query): void
    {
        $stats = (clone $query)->selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN user_type = "user" AND user_id > 0 THEN 1 ELSE 0 END) as user_count,
            SUM(CASE WHEN user_type = "mahasiswa" THEN 1 ELSE 0 END) as mhs_count,
            SUM(CASE WHEN user_type = "dosen" THEN 1 ELSE 0 END) as dsn_count
        ')->first();

        $data['totalLogs'] = $stats->total ?? 0;
        $data['userLogs'] = $stats->user_count ?? 0;
        $data['mahasiswaLogs'] = $stats->mhs_count ?? 0;
        $data['dosenLogs'] = $stats->dsn_count ?? 0;

        // Limit displayed rows to 200 to prevent heavy DOM freeze
        $data['logs'] = (clone $query)->with('user')
            ->latest()
            ->limit(200)
            ->get();
    }

    public function renderLogAktivitas(Request $request)
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Log Aktivitas";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $baseQuery = $this->applyNoiseFilter(LogAktivitas::query(), $request);
        $this->populateLogSummaryData($data, $baseQuery);

        return view('master.pengaturan.log-aktivitas-index', $data, compact('user'));
    }

    public function viewLogAktivitas($id)
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Detail Log Aktivitas";
        $data['academy'] = "Siakad PT by Esec Academy";
        
        $data['log'] = LogAktivitas::with('user')
            ->findOrFail($id);
            
        // Get related logs for the same model
        $data['relatedLogs'] = LogAktivitas::with('user')
            ->where('model_type', $data['log']->model_type)
            ->where('model_id', $data['log']->model_id)
            ->where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();
        
        return view('master.pengaturan.log-aktivitas-view', $data, compact('user'));
    }

    public function filterLogAktivitas(Request $request)
    {
        try {
            $user = Auth::user();
            $data['webs'] = WebSetting::getSettings();
            $data['spref'] = $user ? $user->prefix : '';
            $data['menus'] = "Master";
            $data['pages'] = "Log Aktivitas";
            $data['academy'] = "Siakad PT by Esec Academy";

            $query = $this->applyNoiseFilter(LogAktivitas::with('user'), $request);

            // Filter by user type
            if ($request->filled('user_type')) {
                $query->where('user_type', $request->user_type);
            }

            // Filter by action
            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            // Filter by date range
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            }

            // Filter by model type
            if ($request->filled('model_type')) {
                $query->where('model_type', $request->model_type);
            }

            // Filter specifically by User (nama / username / email / NIM)
            if ($request->filled('user_search')) {
                $userTerm = trim((string) $request->user_search);
                $matchedMap = $this->findMatchingUserIdsByType($userTerm);
                $likeUser = '%' . $userTerm . '%';

                $query->where(function ($outer) use ($matchedMap, $likeUser) {
                    $this->applyMatchedUsersWhere($outer, $matchedMap);
                    $outer->orWhere(function ($unknown) use ($likeUser) {
                        $unknown->where('user_id', 0)
                                ->where('description', 'like', $likeUser);
                    });
                });
            }

            // Filter by keyword (description, IP address, OR matching user name/NIM)
            if ($request->filled('keyword')) {
                $kwTerm = trim((string) $request->keyword);
                $kw = '%' . $kwTerm . '%';
                $matchedMap = $this->findMatchingUserIdsByType($kwTerm);

                $query->where(function ($outer) use ($kw, $matchedMap) {
                    $outer->where('description', 'like', $kw)
                          ->orWhere('ip_address', 'like', $kw)
                          ->orWhere(function ($userSub) use ($matchedMap) {
                              $this->applyMatchedUsersWhere($userSub, $matchedMap);
                          });
                });
            }

            $this->populateLogSummaryData($data, $query);

            return view('master.pengaturan.log-aktivitas-index', $data, compact('user'));

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memfilter log: ' . $e->getMessage());
        }
    }

    public function deleteLogAktivitas($id)
    {
        try {
            DB::beginTransaction();

            $log = LogAktivitas::findOrFail($id);
            
            // Only allow deletion of logs older than 30 days
            if (!$log->created_at || $log->created_at->gt(now()->subDays(30))) {
                return redirect()->back()->with('error', 'Log aktivitas hanya dapat dihapus setelah 30 hari');
            }

            $log->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Log aktivitas berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus log: ' . $e->getMessage());
        }
    }
}
