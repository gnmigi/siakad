<?php

namespace App\Http\Controllers\Master\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Use System
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
// Use Models
use App\Models\Akademik\MataKuliah;
use App\Models\Akademik\Kurikulum;
use App\Models\Akademik\ProgramStudi;
use App\Models\Dosen;
use App\Models\Pengaturan\WebSetting;

class MataKuliahController extends Controller
{
    public function renderMataKuliah()
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Mata Kuliah";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        $data['mata_kuliah'] = MataKuliah::with(['kurikulum', 'programStudi', 'dosen1', 'dosen2', 'dosen3'])
            ->orderBy('semester', 'asc')
            ->orderBy('code', 'asc')
            ->get();
        $data['kurikulum'] = Kurikulum::where('status', 'Masih Berlaku')->get();
        $data['program_studi'] = ProgramStudi::where('status', 'Aktif')->get();
        $data['dosens'] = Dosen::orderBy('name')->get();

        // Recent mata kuliah ordered by created_at DESC for sidebar
        $data['recent_mata_kuliah'] = MataKuliah::with(['kurikulum', 'programStudi', 'dosen1', 'dosen2', 'dosen3'])
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        // Recent activity logs related to MataKuliah if any
        $data['recent_logs'] = \App\Models\Pengaturan\LogAktivitas::with('user')
            ->where(function($q) {
                $q->where('model_type', 'like', '%MataKuliah%')
                  ->orWhere('description', 'like', '%mata kuliah%');
            })
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();
        
        // Get unique semesters for filter dropdown
        $data['semesters'] = MataKuliah::select('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');
        
        return view('master.akademik.mata-kuliah-index', $data, compact('user'));
    }

    public function getMataKuliahFiltered(Request $request)
    {
        try {
            $query = MataKuliah::with(['kurikulum', 'programStudi', 'dosen1', 'dosen2', 'dosen3']);
            
            // Apply semester filter
            if ($request->filled('semester') && $request->semester != '') {
                $query->where('semester', $request->semester);
            }
            
            // Apply program studi filter
            if ($request->filled('prodi_id') && $request->prodi_id != '') {
                $query->where('prodi_id', $request->prodi_id);
            }

            // Apply dosen filter
            if ($request->filled('dosen_id') && $request->dosen_id != '') {
                $dosenId = $request->dosen_id;
                $query->where(function($q) use ($dosenId) {
                    $q->where('dosen1_id', $dosenId)
                      ->orWhere('dosen2_id', $dosenId)
                      ->orWhere('dosen3_id', $dosenId);
                });
            }
            
            // Apply search filter if provided (name, code, prodi, or lecturer name)
            if ($request->filled('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhereHas('programStudi', function($subQ) use ($search) {
                          $subQ->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('dosen1', function($subQ) use ($search) {
                          $subQ->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('dosen2', function($subQ) use ($search) {
                          $subQ->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('dosen3', function($subQ) use ($search) {
                          $subQ->where('name', 'like', "%{$search}%");
                      });
                });
            }
            
            $mataKuliah = $query->orderBy('semester', 'asc')->orderBy('code', 'asc')->get();
            
            $data = [];
            foreach ($mataKuliah as $key => $item) {
                $dosens = [];
                if ($item->dosen1) {
                    $dosens[] = ['name' => $item->dosen1->name, 'label' => 'Dosen 1'];
                }
                if ($item->dosen2) {
                    $dosens[] = ['name' => $item->dosen2->name, 'label' => 'Dosen 2'];
                }
                if ($item->dosen3) {
                    $dosens[] = ['name' => $item->dosen3->name, 'label' => 'Dosen 3'];
                }

                $data[] = [
                    'no' => $key + 1,
                    'name' => $item->name,
                    'code' => $item->code,
                    'dosens' => $dosens,
                    'program_studi' => $item->programStudi->name ?? '-',
                    'semester' => $item->semester,
                    'bsks' => $item->bsks,
                    'status' => $item->status ?? 'Aktif',
                    'actions' => view('master.akademik.partials.mata-kuliah-actions', compact('item'))->render()
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function handleMataKuliah(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:50|unique:mata_kuliahs,code',
                'kurikulum_id' => 'required|integer',
                'prodi_id' => 'required|integer',
                'requi_id' => 'nullable|integer',
                'dosen1_id' => 'required|integer',
                'dosen2_id' => 'nullable|integer',
                'dosen3_id' => 'nullable|integer',
                'semester' => 'required|integer|min:1|max:14',
                'bsks' => 'required|string|max:10',
                'desc' => 'required|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'docs_rps' => 'nullable|file|mimes:pdf|max:2048',
                'docs_kontrak_kuliah' => 'nullable|file|mimes:pdf|max:2048',
            ]);

            // Use manual code if provided, otherwise generate automatic code
            $code = $request->filled('code') && !empty(trim($request->code)) 
                ? trim($request->code) 
                : 'MK-' . Str::random(8);
            
            // Handle file uploads
            $photo = $request->hasFile('photo') ? $request->file('photo')->store('mata-kuliah/photo', 'public') : 'default.png';
            $docs_rps = $request->hasFile('docs_rps') ? $request->file('docs_rps')->store('mata-kuliah/rps', 'public') : null;
            $docs_kontrak = $request->hasFile('docs_kontrak_kuliah') ? $request->file('docs_kontrak_kuliah')->store('mata-kuliah/kontrak', 'public') : null;
            
            // Create new MataKuliah
            MataKuliah::create([
                'name' => $request->name,
                'code' => $code,
                'kurikulum_id' => $request->kurikulum_id,
                'prodi_id' => $request->prodi_id,
                'requi_id' => $request->requi_id,
                'dosen1_id' => $request->dosen1_id,
                'dosen2_id' => $request->dosen2_id,
                'dosen3_id' => $request->dosen3_id,
                'semester' => $request->semester,
                'bsks' => $request->bsks,
                'desc' => $request->desc,
                'photo' => $photo,
                'docs_rps' => $docs_rps,
                'docs_kontrak_kuliah' => $docs_kontrak,
                'created_by' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Mata Kuliah berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan Mata Kuliah: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateMataKuliah(Request $request, $code)
    {
        try {
            DB::beginTransaction();

            $mataKuliah = MataKuliah::where('code', $code)->firstOrFail();

            $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:mata_kuliahs,code,' . $mataKuliah->id,
                'kurikulum_id' => 'required|integer',
                'prodi_id' => 'required|integer',
                'requi_id' => 'nullable|integer',
                'dosen1_id' => 'required|integer',
                'dosen2_id' => 'nullable|integer',
                'dosen3_id' => 'nullable|integer',
                'semester' => 'required|integer|min:1|max:14',
                'bsks' => 'required|string|max:10',
                'desc' => 'required|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'docs_rps' => 'nullable|file|mimes:pdf|max:2048',
                'docs_kontrak_kuliah' => 'nullable|file|mimes:pdf|max:2048',
            ]);

            // Handle file uploads
            $photo = $request->hasFile('photo') ? $request->file('photo')->store('mata-kuliah/photo', 'public') : $mataKuliah->photo;
            $docs_rps = $request->hasFile('docs_rps') ? $request->file('docs_rps')->store('mata-kuliah/rps', 'public') : $mataKuliah->docs_rps;
            $docs_kontrak = $request->hasFile('docs_kontrak_kuliah') ? $request->file('docs_kontrak_kuliah')->store('mata-kuliah/kontrak', 'public') : $mataKuliah->docs_kontrak_kuliah;

            $mataKuliah->update([
                'name' => $request->name,
                'code' => trim($request->code), // Use the code from form input
                'kurikulum_id' => $request->kurikulum_id,
                'prodi_id' => $request->prodi_id,
                'requi_id' => $request->requi_id,
                'dosen1_id' => $request->dosen1_id,
                'dosen2_id' => $request->dosen2_id,
                'dosen3_id' => $request->dosen3_id,
                'semester' => $request->semester,
                'bsks' => $request->bsks,
                'desc' => $request->desc,
                'photo' => $photo,
                'docs_rps' => $docs_rps,
                'docs_kontrak_kuliah' => $docs_kontrak,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Mata Kuliah berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui Mata Kuliah: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function deleteMataKuliah($code)
    {
        try {
            DB::beginTransaction();

            $mataKuliah = MataKuliah::where('code', $code)->firstOrFail();

            // Optional: Add check if MataKuliah has related JadwalKuliah before deleting
            if ($mataKuliah->jadwalKuliah()->count() > 0) {
                return redirect()->back()->with('error', 'Tidak dapat menghapus Mata Kuliah yang masih memiliki Jadwal Kuliah');
            }

            $mataKuliah->update([
                'deleted_by' => Auth::id()
            ]);
            $mataKuliah->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Mata Kuliah berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Mata Kuliah: ' . $e->getMessage());
        }
    }
}
