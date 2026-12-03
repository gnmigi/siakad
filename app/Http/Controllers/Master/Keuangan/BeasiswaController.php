<?php

namespace App\Http\Controllers\Master\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Beasiswa\MahasiswaBeasiswa;
use App\Models\Mahasantri;
use App\Models\Akademik\ProgramStudi;
use App\Models\Akademik\Kelas;
use App\Models\Pengaturan\WebSetting;
use App\Services\SmartBillingService;
use RealRashid\SweetAlert\Facades\Alert;

class BeasiswaController extends Controller
{
    protected $smartBillingService;

    public function __construct(SmartBillingService $smartBillingService)
    {
        $this->smartBillingService = $smartBillingService;
    }

    public function index(Request $request)
    {
        $data['webs'] = WebSetting::getSettings();
        $data['user'] = Auth::user();
        $data['pages'] = "Manajemen Beasiswa";
        $data['menus'] = "Master Keuangan";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        
        $user = Auth::user();
        $prefix = ($user && !empty($user->prefix)) 
            ? str_replace('.', '', $user->prefix) 
            : 'web-admin';
        $data['spref'] = $prefix . '.';

        $query = MahasiswaBeasiswa::with(['mahasiswa.prodi', 'mahasiswa.kelas', 'creator'])
            ->latest();

        // Filter by preset
        if ($request->filled('preset') && $request->preset !== 'all') {
            $query->where('kategori_preset', $request->preset);
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }

        // Search by student name or nim
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('numb_nim', 'like', "%{$search}%");
            });
        }

        $data['beasiswas'] = $query->paginate(15);
        $data['presets'] = MahasiswaBeasiswa::getPresets();
        $data['prodis'] = ProgramStudi::orderBy('name')->get();
        $data['kelasList'] = Kelas::orderBy('name')->get();

        // Statistics
        $data['totalBeasiswa'] = MahasiswaBeasiswa::count();
        $data['activeBeasiswa'] = MahasiswaBeasiswa::where('is_active', true)->count();
        $data['fullBeasiswa'] = MahasiswaBeasiswa::where('is_active', true)->where('nilai_potongan', '>=', 100)->where('jenis_potongan', 'percentage')->count();
        $data['partialBeasiswa'] = MahasiswaBeasiswa::where('is_active', true)->where('nilai_potongan', '<', 100)->count();

        return view('master.keuangan.beasiswa-index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'nullable|exists:mahasiswas,id',
            'mahasiswa_ids' => 'nullable|array',
            'mahasiswa_ids.*' => 'exists:mahasiswas,id',
            'kategori_preset' => 'required|string',
            'nama_beasiswa_internal' => 'required|string|max:255',
            'label_publik' => 'nullable|string|max:100',
            'jenis_potongan' => 'required|in:percentage,nominal',
            'nilai_potongan' => 'required|numeric|min:0',
            'cakupan_tagihan' => 'required|in:all,spp,registrasi',
            'berlaku_mulai_semester' => 'required|integer|min:1|max:14',
            'berlaku_sampai_semester' => 'required|integer|min:1|max:14|gte:berlaku_mulai_semester',
            'berlaku_sampai_tanggal' => 'nullable|date',
            'catatan_internal' => 'nullable|string',
            'apply_to_bills' => 'nullable|boolean',
        ]);

        $mhsIds = [];
        if ($request->has('mahasiswa_ids') && is_array($request->mahasiswa_ids)) {
            $mhsIds = array_values(array_unique(array_filter($request->mahasiswa_ids)));
        } elseif ($request->filled('mahasiswa_id')) {
            $mhsIds = [$request->mahasiswa_id];
        }

        if (empty($mhsIds)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pilih minimal satu mahasantri penerima beasiswa.'
                ], 422);
            }
            Alert::error('Gagal', 'Pilih minimal satu mahasantri penerima beasiswa.');
            return redirect()->back()->withInput();
        }

        try {
            DB::beginTransaction();

            $createdCount = 0;
            $updatedBillsCount = 0;

            foreach ($mhsIds as $mId) {
                $beasiswa = MahasiswaBeasiswa::create([
                    'mahasiswa_id' => $mId,
                    'kategori_preset' => $request->kategori_preset,
                    'nama_beasiswa_internal' => $request->nama_beasiswa_internal,
                    'label_publik' => $request->label_publik ?: 'Beasiswa',
                    'jenis_potongan' => $request->jenis_potongan,
                    'nilai_potongan' => $request->nilai_potongan,
                    'cakupan_tagihan' => $request->cakupan_tagihan,
                    'berlaku_mulai_semester' => $request->berlaku_mulai_semester,
                    'berlaku_sampai_semester' => $request->berlaku_sampai_semester,
                    'berlaku_sampai_tanggal' => $request->berlaku_sampai_tanggal,
                    'is_active' => true,
                    'catatan_internal' => $request->catatan_internal,
                    'created_by' => Auth::id(),
                ]);
                $createdCount++;

                if ($request->boolean('apply_to_bills')) {
                    $updatedBillsCount += $this->smartBillingService->applyBeasiswaToUnpaidBills($beasiswa);
                }
            }

            DB::commit();

            if ($createdCount === 1) {
                $message = 'Beasiswa berhasil ditambahkan.';
            } else {
                $message = "Berhasil menambahkan beasiswa untuk {$createdCount} mahasantri sekaligus.";
            }

            if ($updatedBillsCount > 0) {
                $message .= " Dan {$updatedBillsCount} tagihan aktif berhasil disesuaikan dengan potongan beasiswa.";
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'created_count' => $createdCount,
                    'updated_bills_count' => $updatedBillsCount
                ]);
            }

            Alert::success('Berhasil', $message);
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving beasiswa: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan beasiswa: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_preset' => 'required|string',
            'nama_beasiswa_internal' => 'required|string|max:255',
            'label_publik' => 'nullable|string|max:100',
            'jenis_potongan' => 'required|in:percentage,nominal',
            'nilai_potongan' => 'required|numeric|min:0',
            'cakupan_tagihan' => 'required|in:all,spp,registrasi',
            'berlaku_mulai_semester' => 'required|integer|min:1|max:14',
            'berlaku_sampai_semester' => 'required|integer|min:1|max:14|gte:berlaku_mulai_semester',
            'berlaku_sampai_tanggal' => 'nullable|date',
            'catatan_internal' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'apply_to_bills' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $beasiswa = MahasiswaBeasiswa::findOrFail($id);
            $beasiswa->update([
                'kategori_preset' => $request->kategori_preset,
                'nama_beasiswa_internal' => $request->nama_beasiswa_internal,
                'label_publik' => $request->label_publik ?: 'Beasiswa',
                'jenis_potongan' => $request->jenis_potongan,
                'nilai_potongan' => $request->nilai_potongan,
                'cakupan_tagihan' => $request->cakupan_tagihan,
                'berlaku_mulai_semester' => $request->berlaku_mulai_semester,
                'berlaku_sampai_semester' => $request->berlaku_sampai_semester,
                'berlaku_sampai_tanggal' => $request->berlaku_sampai_tanggal,
                'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $beasiswa->is_active,
                'catatan_internal' => $request->catatan_internal,
                'updated_by' => Auth::id(),
            ]);

            $updatedBillsCount = 0;
            if ($request->boolean('apply_to_bills')) {
                $updatedBillsCount = $this->smartBillingService->applyBeasiswaToUnpaidBills($beasiswa);
            }

            DB::commit();

            $message = 'Data beasiswa berhasil diperbarui.';
            if ($updatedBillsCount > 0) {
                $message .= " Dan {$updatedBillsCount} tagihan aktif berhasil disesuaikan.";
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => $beasiswa
                ]);
            }

            Alert::success('Berhasil', $message);
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating beasiswa: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui beasiswa: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $beasiswa = MahasiswaBeasiswa::findOrFail($id);
            $beasiswa->delete();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data beasiswa berhasil dihapus.'
                ]);
            }

            Alert::success('Berhasil', 'Data beasiswa berhasil dihapus.');
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Error deleting beasiswa: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus beasiswa: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function toggleStatus(Request $request, $id)
    {
        try {
            $beasiswa = MahasiswaBeasiswa::findOrFail($id);
            $beasiswa->is_active = !$beasiswa->is_active;
            $beasiswa->updated_by = Auth::id();
            $beasiswa->save();

            $statusText = $beasiswa->is_active ? 'diaktifkan' : 'dinonaktifkan';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Beasiswa berhasil {$statusText}.",
                    'is_active' => $beasiswa->is_active
                ]);
            }

            Alert::success('Berhasil', "Beasiswa berhasil {$statusText}.");
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Error toggling beasiswa status: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengubah status: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function applyToBills(Request $request, $id)
    {
        try {
            $beasiswa = MahasiswaBeasiswa::findOrFail($id);
            $count = $this->smartBillingService->applyBeasiswaToUnpaidBills($beasiswa);

            return response()->json([
                'success' => true,
                'message' => "Berhasil menerapkan potongan beasiswa ke {$count} tagihan aktif yang belum dibayar.",
                'count' => $count
            ]);

        } catch (\Exception $e) {
            Log::error('Error applying beasiswa to bills: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menerapkan potongan ke tagihan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function searchMahasiswa(Request $request)
    {
        $search = $request->input('term', $request->input('q', ''));
        $prodiId = $request->input('prodi_id');
        $kelasId = $request->input('kelas_id');
        $semester = $request->input('semester');
        
        $query = Mahasantri::where('type', 1);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('numb_nim', 'like', "%{$search}%");
            });
        }

        if (!empty($prodiId)) {
            $query->where('prodi_id', $prodiId);
        }
        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }
        if (!empty($semester)) {
            $query->where('semester', $semester);
        }

        $limit = (int) $request->input('limit', (empty($search) && empty($prodiId) && empty($kelasId) && empty($semester)) ? 25 : 100);

        $students = $query->with(['prodi', 'kelas'])
            ->orderBy('name')
            ->take($limit)
            ->get()
            ->map(function ($s) {
                $nim = $s->numb_nim ?: ($s->nim ?: 'Tanpa NIM');
                $prodi = $s->prodi->name ?? '-';
                $kelas = $s->kelas->name ?? '';
                $sem = $s->semester ?? 1;
                $extra = $prodi . ($kelas ? " - {$kelas}" : '') . ", Sem {$sem}";
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'nim' => $nim,
                    'prodi' => $prodi,
                    'kelas' => $kelas,
                    'semester' => $sem,
                    'text' => "{$nim} - {$s->name} ({$extra})"
                ];
            });

        return response()->json([
            'results' => $students,
            'count' => $students->count()
        ]);
    }
}
