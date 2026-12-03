<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaturan\WebSetting;
use App\Models\Mahasantri;
use App\Models\Dosen;
use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\Kelas;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;

class DosenPenasehatController extends Controller
{
    public function index(Request $request)
    {
        $data['webs'] = WebSetting::getSettings();
        
        $prefix = $this->getRoutePrefix();
        $data['spref'] = $prefix . '.';
        
        $data['menus'] = "Data Akademik";
        $data['pages'] = "Dosen Penasehat";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        // Build query with filters
        $query = Mahasantri::with(['dosenPenasehat', 'prodi', 'kelas'])
                           ->where('type', 1); // Only active students

        // Filter by program studi
        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }

        // Filter by semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter by status (dengan/tanpa penasehat)
        if ($request->filled('status')) {
            if ($request->status === 'dengan_penasehat') {
                $query->whereNotNull('dosen_penasehat_id');
            } elseif ($request->status === 'tanpa_penasehat') {
                $query->whereNull('dosen_penasehat_id');
            }
        }

        // Search by name or NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('numb_nim', 'LIKE', "%{$search}%");
            });
        }

        // Get paginated results
        $data['mahasiswa'] = $query->orderBy('name')->paginate(20)->withQueryString();

        // Get available dosen for assignment (with preloaded active bimbingan count)
        $data['dosens'] = Dosen::where('type', 1)
                              ->withCount(['mahasiswaBimbingan as active_bimbingan_count' => function($q) {
                                  $q->where('type', 1);
                              }])
                              ->orderBy('name')
                              ->get();

        // Get program studi for filtering
        $data['prodis'] = ProgramStudi::orderBy('name')->get();

        // Get kelas for filtering
        $data['kelasList'] = Kelas::orderBy('name')->get();

        // Get available semesters
        $dbSemesters = Mahasantri::where('type', 1)->whereNotNull('semester')->distinct()->orderBy('semester')->pluck('semester')->toArray();
        $data['semesters'] = !empty($dbSemesters) ? $dbSemesters : [1, 2, 3, 4, 5, 6, 7, 8];

        // Statistics (always show total stats, not filtered)
        $data['stats'] = [
            'total_mahasiswa' => Mahasantri::where('type', 1)->count(),
            'mahasiswa_dengan_penasehat' => Mahasantri::where('type', 1)->whereNotNull('dosen_penasehat_id')->count(),
            'mahasiswa_tanpa_penasehat' => Mahasantri::where('type', 1)->whereNull('dosen_penasehat_id')->count(),
            'total_dosen_penasehat' => Dosen::where('type', 1)->whereHas('mahasiswaBimbingan')->distinct()->count(),
        ];

        // Pass current filter values to view
        $data['current_filters'] = [
            'prodi_id' => $request->prodi_id,
            'status' => $request->status,
            'semester' => $request->semester,
            'kelas_id' => $request->kelas_id,
            'search' => $request->search,
        ];
        
        return view('master.akademik.dosen-penasehat-index', $data);
    }

    public function assign(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        try {
            $mahasiswa = Mahasantri::findOrFail($request->mahasiswa_id);
            $dosen = Dosen::findOrFail($request->dosen_id);

            $mahasiswa->dosen_penasehat_id = $request->dosen_id;
            $mahasiswa->save();

            Alert::success('Berhasil', "Dosen penasehat {$dosen->name} berhasil ditugaskan untuk {$mahasiswa->name}");
            
            // Determine the correct redirect route based on current route
            $prefix = $this->getRoutePrefix();
            return redirect()->route($prefix . '.akademik.dosen-penasehat-render');

        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat menugaskan dosen penasehat: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function remove(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
        ]);

        try {
            $mahasiswa = Mahasantri::findOrFail($request->mahasiswa_id);
            $mahasiswa->dosen_penasehat_id = null;
            $mahasiswa->save();

            Alert::success('Berhasil', "Dosen penasehat untuk {$mahasiswa->name} berhasil dihapus");
            
            // Determine the correct redirect route based on current route
            $prefix = $this->getRoutePrefix();
            return redirect()->route($prefix . '.akademik.dosen-penasehat-render');

        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat menghapus dosen penasehat: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function bulkAssign(Request $request)
    {
        $request->validate([
            'mahasiswa_ids' => 'required|array',
            'mahasiswa_ids.*' => 'exists:mahasiswas,id',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        try {
            $dosen = Dosen::findOrFail($request->dosen_id);
            $count = Mahasantri::whereIn('id', $request->mahasiswa_ids)
                               ->update(['dosen_penasehat_id' => $request->dosen_id]);

            Alert::success('Berhasil', "Dosen penasehat {$dosen->name} berhasil ditugaskan untuk {$count} mahasiswa");
            
            // Determine the correct redirect route based on current route
            $prefix = $this->getRoutePrefix();
            return redirect()->route($prefix . '.akademik.dosen-penasehat-render');

        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat menugaskan dosen penasehat: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function searchAjax(Request $request)
    {
        try {
            // Log the request for debugging
            Log::info('AJAX Search Request', [
                'search' => $request->search,
                'prodi_id' => $request->prodi_id,
                'status' => $request->status
            ]);

            // Build query with filters
            $query = Mahasantri::with(['dosenPenasehat', 'prodi', 'kelas'])
                               ->where('type', 1); // Only active students

            // Filter by program studi
            if ($request->filled('prodi_id')) {
                $query->where('prodi_id', $request->prodi_id);
            }

            // Filter by semester
            if ($request->filled('semester')) {
                $query->where('semester', $request->semester);
            }

            // Filter by kelas
            if ($request->filled('kelas_id')) {
                $query->where('kelas_id', $request->kelas_id);
            }

            // Filter by status (dengan/tanpa penasehat)
            if ($request->filled('status')) {
                if ($request->status === 'dengan_penasehat') {
                    $query->whereNotNull('dosen_penasehat_id');
                } elseif ($request->status === 'tanpa_penasehat') {
                    $query->whereNull('dosen_penasehat_id');
                }
            }

            // Search by name or NIM
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('numb_nim', 'LIKE', "%{$search}%");
                });
            }

            // Get paginated results
            $mahasiswa = $query->orderBy('name')->paginate(20)->withQueryString();

            // Log query results
            Log::info('Query Results', [
                'total' => $mahasiswa->total(),
                'count' => $mahasiswa->count()
            ]);

            $prefix = $this->getRoutePrefix();
            $spref = $prefix . '.';

            // Handle pagination display text
            $firstItem = $mahasiswa->firstItem() ?: 0;
            $lastItem = $mahasiswa->lastItem() ?: 0;
            $total = $mahasiswa->total();
            
            $showingText = $total > 0 
                ? "Menampilkan {$firstItem} sampai {$lastItem} dari {$total} mahasiswa"
                : "Tidak ada data mahasiswa ditemukan";

            // Try to render the view
            try {
                $html = view('master.akademik.partials.dosen-penasehat-table', [
                    'mahasiswa' => $mahasiswa,
                    'spref' => $spref
                ])->render();
                
                $pagination = $mahasiswa->onEachSide(1)->links('pagination::bootstrap-4')->render();
                
                Log::info('View rendered successfully');
                
            } catch (\Exception $viewException) {
                Log::error('View rendering failed', [
                    'error' => $viewException->getMessage(),
                    'trace' => $viewException->getTraceAsString()
                ]);
                throw $viewException;
            }

            // Return JSON response with HTML content
            return response()->json([
                'success' => true,
                'html' => $html,
                'pagination' => $pagination,
                'total' => $total,
                'showing' => $showingText
            ]);

        } catch (\Exception $e) {
            Log::error('AJAX Search Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mencari data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Distribusi Otomatis Dosen Penasehat Secara Acak & Merata Berkeadilan
     */
    public function autoDistribute(Request $request)
    {
        $request->validate([
            'dosen_ids' => 'required|array|min:1',
            'dosen_ids.*' => 'exists:dosens,id',
            'target_mode' => 'required|in:tanpa_penasehat,selected,filtered,semua',
            'mahasiswa_ids' => 'nullable|array',
            'mahasiswa_ids.*' => 'exists:mahasiswas,id',
            'distribution_method' => 'nullable|in:random,sequential',
        ], [
            'dosen_ids.required' => 'Pilih minimal satu dosen penasehat yang berhak ditugaskan.',
            'dosen_ids.min' => 'Pilih minimal satu dosen penasehat.',
        ]);

        try {
            $dosenIds = array_values(array_unique($request->dosen_ids));
            $targetMode = $request->target_mode;
            $method = $request->distribution_method ?? 'random';

            // Query mahasiswa yang menjadi target
            $query = Mahasantri::where('type', 1);

            if ($targetMode === 'selected') {
                if (empty($request->mahasiswa_ids)) {
                    Alert::warning('Perhatian', 'Tidak ada mahasiswa yang dipilih dari checkbox tabel.');
                    return redirect()->back();
                }
                $query->whereIn('id', $request->mahasiswa_ids);
            } elseif ($targetMode === 'tanpa_penasehat') {
                $query->whereNull('dosen_penasehat_id');
                if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
                if ($request->filled('semester')) $query->where('semester', $request->semester);
                if ($request->filled('kelas_id')) $query->where('kelas_id', $request->kelas_id);
            } elseif ($targetMode === 'filtered') {
                if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
                if ($request->filled('semester')) $query->where('semester', $request->semester);
                if ($request->filled('kelas_id')) $query->where('kelas_id', $request->kelas_id);
                if ($request->filled('status')) {
                    if ($request->status === 'dengan_penasehat') $query->whereNotNull('dosen_penasehat_id');
                    elseif ($request->status === 'tanpa_penasehat') $query->whereNull('dosen_penasehat_id');
                }
            }

            $students = $query->get();

            if ($students->isEmpty()) {
                Alert::warning('Perhatian', 'Tidak ada data mahasiswa yang memenuhi kriteria target distribusi saat ini.');
                return redirect()->back();
            }

            // Shuffle atau urutkan mahasiswa
            if ($method === 'random') {
                $studentsList = $students->shuffle()->values();
                shuffle($dosenIds);
            } else {
                $studentsList = $students->sortBy('numb_nim')->values();
            }

            $totalStudents = $studentsList->count();
            $totalDosens = count($dosenIds);
            $dosenCounts = array_fill_keys($dosenIds, 0);

            // Pembagian Merata & Berkeadilan (Round-Robin)
            // Selisih jatah mahasiswa antar dosen dijamin maksimal 1!
            foreach ($studentsList as $index => $mhs) {
                $chosenDosenId = $dosenIds[$index % $totalDosens];
                $mhs->dosen_penasehat_id = $chosenDosenId;
                $mhs->save();
                $dosenCounts[$chosenDosenId]++;
            }

            $dosenNames = Dosen::whereIn('id', $dosenIds)->pluck('name', 'id');
            $summaryParts = [];
            foreach ($dosenCounts as $dId => $c) {
                $name = $dosenNames[$dId] ?? "Dosen #$dId";
                $summaryParts[] = "{$name}: {$c} mhs";
            }

            $summaryStr = implode(', ', $summaryParts);
            Alert::success('Distribusi Berhasil!', "Sebanyak {$totalStudents} mahasiswa berhasil dibagikan secara adil merata kepada {$totalDosens} dosen penasehat ({$summaryStr}).");

            $prefix = $this->getRoutePrefix();
            return redirect()->route($prefix . '.akademik.dosen-penasehat-render');

        } catch (\Exception $e) {
            Log::error('Auto Distribute Error: ' . $e->getMessage());
            Alert::error('Gagal', 'Terjadi kesalahan saat membagikan dosen penasehat: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Helper to safely get the current route prefix for redirects
     */
    private function getRoutePrefix()
    {
        $routeName = request()->route() ? (request()->route()->getName() ?? '') : '';
        $routeParts = explode('.', $routeName);
        $validPrefixes = ['web-admin', 'akademik', 'finance', 'kemahasiswaan', 'it', 'library', 'umum', 'admisi'];
        return (!empty($routeParts[0]) && in_array($routeParts[0], $validPrefixes))
            ? $routeParts[0]
            : (auth()->user() ? str_replace('.', '', auth()->user()->prefix) : 'web-admin');
    }
}
