<?php

namespace App\Http\Controllers\Master\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Use System
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
// Use Models
use App\Models\Dosen;
use App\Models\Akademik\PertemuanKuliah;
use App\Models\Pengaturan\WebSetting;
// Use Plugins

class DosenController extends Controller
{
    public function renderDosen()
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Dosen";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        $data['dosen'] = Dosen::latest()->get();
        
        return view('master.pengguna.dosen-index', $data, compact('user'));
    }

    public function viewDosen($code)
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Master";
        $data['pages'] = "Dosen";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;
        $data['dosen'] = Dosen::where('code', $code)->first();
        
        return view('master.pengguna.dosen-views', $data, compact('user'));
    }

    public function handleProfile(Request $request, $code)
    {
        try {
            DB::beginTransaction();
            
            $dosen = Dosen::where('code', $code)->firstOrFail();
            
            // Base validation rules
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:dosens,email,' . $dosen->id,
                'phone' => 'required|string|unique:dosens,phone,' . $dosen->id,
                'title_front' => 'nullable|string|max:50',
                'title_behind' => 'nullable|string|max:50',
                'bio_blood' => 'nullable|string|max:5',
                'bio_height' => 'nullable|string',
                'bio_weight' => 'nullable|string',
                'bio_gender' => 'nullable|string|in:Laki-laki,Perempuan',
                'bio_religion' => 'nullable|string|max:50',
                'bio_placebirth' => 'nullable|string|max:100',
                'bio_nationality' => 'nullable|string|max:50',
                'bio_datebirth' => 'nullable|date',
                'link_ig' => 'nullable|string',
                'link_fb' => 'nullable|string',
                'link_in' => 'nullable|string',
                'ktp_addres' => 'nullable|string',
                'ktp_rt' => 'nullable|string',
                'ktp_rw' => 'nullable|string',
                'ktp_village' => 'nullable|string',
                'ktp_subdistrict' => 'nullable|string',
                'ktp_city' => 'nullable|string',
                'ktp_province' => 'nullable|string',
                'ktp_poscode' => 'nullable|string',
                'domicile_same' => 'required|in:Yes,No',
                'domicile_addres' => 'nullable|string',
                'domicile_rt' => 'nullable|string',
                'domicile_rw' => 'nullable|string',
                'domicile_village' => 'nullable|string',
                'domicile_subdistrict' => 'nullable|string',
                'domicile_city' => 'nullable|string',
                'domicile_province' => 'nullable|string',
                'domicile_poscode' => 'nullable|string',
                'numb_kk' => 'nullable|string|max:20',
                'numb_ktp' => 'nullable|string|max:20',
                'numb_npsn' => 'nullable|string|max:20',
                'numb_nidn' => 'nullable|string|max:20',
                'numb_nitk' => 'nullable|string|max:20',
                'numb_staff' => 'nullable|string|max:20',
                'edu1_type' => 'nullable|string|in:SMA/SMK,Diploma,Sarjana,Magister,Doktor',
                'edu1_place' => 'nullable|string|max:255',
                'edu1_major' => 'nullable|string|max:255',
                'edu1_average_score' => 'nullable|string',
                'edu1_graduate_year' => 'nullable|string',
                'edu2_type' => 'nullable|string|in:SMA/SMK,Diploma,Sarjana,Magister,Doktor',
                'edu2_place' => 'nullable|string|max:255',
                'edu2_major' => 'nullable|string|max:255',
                'edu2_average_score' => 'nullable|string',
                'edu2_graduate_year' => 'nullable|string',
                'edu3_type' => 'nullable|string|in:SMA/SMK,Diploma,Sarjana,Magister,Doktor',
                'edu3_place' => 'nullable|string|max:255',
                'edu3_major' => 'nullable|string|max:255',
                'edu3_average_score' => 'nullable|string',
                'edu3_graduate_year' => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ];

            // Add conditional validation for domicile address
            if ($request->domicile_same === 'No') {
                $rules['domicile_addres'] = 'required|string';
                $rules['domicile_rt'] = 'required|string';
                $rules['domicile_rw'] = 'required|string';
                $rules['domicile_village'] = 'required|string';
                $rules['domicile_subdistrict'] = 'required|string';
                $rules['domicile_city'] = 'required|string';
                $rules['domicile_province'] = 'required|string';
                $rules['domicile_poscode'] = 'required|string';
            }

            $validatedData = $request->validate($rules);

            $updateData = \Illuminate\Support\Arr::except($validatedData, ['photo']);
            
            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Hapus foto lama
                if ($dosen->photo && $dosen->photo !== 'default.jpg') {
                    Storage::disk('public')->delete('images/profile/' . $dosen->photo);
                }
            
                // Simpan foto baru
                $photoName = time() . '-' . $dosen->code . '-' . uniqid() .'.' . $request->photo->getClientOriginalExtension();
                $request->photo->storeAs('images/profile', $photoName, 'public');
                $updateData['photo'] = $photoName;
            }

            // Handle domicile address
            if ($request->domicile_same === 'Yes') {
                $updateData['domicile_addres'] = $request->ktp_addres;
                $updateData['domicile_rt'] = $request->ktp_rt;
                $updateData['domicile_rw'] = $request->ktp_rw;
                $updateData['domicile_village'] = $request->ktp_village;
                $updateData['domicile_subdistrict'] = $request->ktp_subdistrict;
                $updateData['domicile_city'] = $request->ktp_city;
                $updateData['domicile_province'] = $request->ktp_province;
                $updateData['domicile_poscode'] = $request->ktp_poscode;
            }

            $updateData['updated_by'] = Auth::id();
            $dosen->update($updateData);

            DB::commit();
            $spref = Auth::user() ? Auth::user()->prefix : '';
            return redirect()->route($spref . 'pengguna.dosen-views', $code)->with('success', 'Profile berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function handleDosen(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:dosens,email',
                'phone' => 'required|string|unique:dosens,phone',
                'password' => 'required|string|min:6',
                'type' => 'required|integer|between:0,7'
            ]);

            $code = 'DSN-' . strtoupper(Str::random(8));
            
            $dosen = Dosen::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'code' => $code,
                'type' => $request->type,
                'created_by' => Auth::id()
            ]);

            DB::commit();
            $spref = Auth::user() ? Auth::user()->prefix : '';
            return redirect()->route($spref . 'pengguna.dosen-render')->with('success', 'Dosen berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function updateDosen(Request $request, $code)
    {
        try {
            DB::beginTransaction();
            
            $dosen = Dosen::where('code', $code)->firstOrFail();
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:dosens,email,' . $dosen->id,
                'phone' => 'required|string|unique:dosens,phone,' . $dosen->id,
                'password' => 'nullable|string|min:6',
                'type' => 'required|integer|between:0,7'
            ]);

            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'type' => $request->type,
                'updated_by' => Auth::id()
            ];
            
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }
            
            $dosen->update($updateData);

            DB::commit();
            $spref = Auth::user() ? Auth::user()->prefix : '';
            return redirect()->route($spref . 'pengguna.dosen-render')->with('success', 'Data dosen berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteDosen($code)
    {
        try {
            DB::beginTransaction();

            $dosen = Dosen::where('code', $code)->firstOrFail();
            
            // Prevent self-deletion if logged in as dosen
            if (Auth::guard('dosen')->check() && Auth::guard('dosen')->id() === $dosen->id) {
                return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri');
            }

            $dosen->update([
                'deleted_by' => Auth::id()
            ]);
            $dosen->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Dosen berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Dosen: ' . $e->getMessage());
        }
    }

    public function rekapAsdos(Request $request)
    {
        $user = Auth::user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Data Akademik";
        $data['pages'] = "Rekap Tugas & Kehadiran Mengajar (Dosen & Asdos)";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));
        $kategori = $request->query('kategori', 'all'); // 'all', '1' (Dosen Utama), '2' (Asisten Dosen)
        $dosenId = $request->query('dosen_id', $request->query('asdos_id', 'all'));
        $kelasTab = $request->query('kelas_tab', 'all');

        // Query daftar pengajar (Dosen Aktif dan Asisten Dosen)
        $pengajarQuery = Dosen::query();
        if ($kategori === '1') {
            $pengajarQuery->where('type', 1);
        } elseif ($kategori === '2') {
            $pengajarQuery->where('type', 2);
        } else {
            $pengajarQuery->whereIn('type', [1, 2]);
        }
        $pengajarList = $pengajarQuery->orderBy('type', 'asc')->orderBy('name', 'asc')->get();
        $data['pengajarList'] = $pengajarList;
        $data['asdosList'] = $pengajarList; // Backward compatibility
        $data['kategori'] = $kategori;

        $query = \App\Models\Akademik\PertemuanKuliah::with(['mataKuliah.programStudi', 'mataKuliah.dosen1', 'dosen', 'asdos']);

        if ($dosenId && $dosenId !== 'all') {
            $this->applyPengajarFilterToPertemuanQuery($query, (int)$dosenId);
        }

        if ($bulan && $bulan !== 'all') {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun && $tahun !== 'all') {
            $query->whereYear('tanggal', $tahun);
        }

        $allPertemuans = (clone $query)->orderBy('tanggal', 'desc')->get();

        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['dosenId'] = $dosenId;
        $data['asdosId'] = $dosenId; // Backward compatibility

        $rekapMetrics = $this->buildPengajarSummaryAndTotals($pengajarList, $allPertemuans, $dosenId);

        $data['summary'] = $rekapMetrics['summary'];
        $data['grandTotalSesi'] = $rekapMetrics['grandTotalSesi'];
        $data['grandTotalOffline'] = $rekapMetrics['grandTotalOffline'];
        $data['grandTotalOnline'] = $rekapMetrics['grandTotalOnline'];
        $data['grandTotalTugas'] = $rekapMetrics['grandTotalTugas'];
        $data['totalPengajarAktif'] = $rekapMetrics['totalPengajarAktif'];
        $data['totalAsdosAktif'] = $rekapMetrics['totalPengajarAktif']; // Compatibility
        $data['totalMatkulDidampingi'] = $rekapMetrics['totalMatkulDidampingi'];

        // Hitung daftar tab kelas dari data pertemuan periode aktif (REG A diurutkan lebih dulu)
        $kelasTabs = [];
        foreach ($allPertemuans as $pt) {
            $baseKel = trim(explode(' (', (string) ($pt->kelompok ?? ''))[0]);
            if ($baseKel === '') {
                $baseKel = 'Tanpa Kelas';
            }
            $kelasTabs[$baseKel] = ($kelasTabs[$baseKel] ?? 0) + 1;
        }
        uksort($kelasTabs, function ($a, $b) {
            $aRegA = str_contains(strtoupper($a), 'REG A') || str_contains(strtoupper($a), 'REGULER A');
            $bRegA = str_contains(strtoupper($b), 'REG A') || str_contains(strtoupper($b), 'REGULER A');
            if ($aRegA !== $bRegA) {
                return $aRegA ? -1 : 1;
            }
            return strcmp($a, $b);
        });

        if ($kelasTab !== 'all' && !isset($kelasTabs[$kelasTab])) {
            $kelasTab = 'all';
        }

        $data['kelasTabs'] = $kelasTabs;
        $data['kelasTab'] = $kelasTab;
        $data['allPertemuansTotal'] = $allPertemuans->count();

        if ($kelasTab !== 'all') {
            if ($kelasTab === 'Tanpa Kelas') {
                $query->where(function ($q) {
                    $q->whereNull('kelompok')->orWhere('kelompok', '');
                });
            } else {
                $query->where(function ($q) use ($kelasTab) {
                    $q->where('kelompok', $kelasTab)
                      ->orWhere('kelompok', 'like', $kelasTab . ' (%');
                });
            }
        }

        // Paginate riwayat pertemuan untuk tabel rincian layar
        $perPage = (int) $request->query('per_page', 15);
        $data['pertemuans'] = $query->orderBy('tanggal', 'desc')->paginate($perPage)->withQueryString();

        return view('master.pengguna.rekap-asdos', $data, compact('user'));
    }

    public function printRekapAsdos(Request $request)
    {
        $user = Auth::guard('web')->user();
        $webs = WebSetting::getSettings();
        $data['webs'] = $webs;
        $data['user'] = $user;

        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));
        $kategori = $request->query('kategori', 'all');
        $dosenId = $request->query('dosen_id', $request->query('asdos_id', 'all'));

        $pengajarQuery = Dosen::query();
        if ($kategori === '1') {
            $pengajarQuery->where('type', 1);
        } elseif ($kategori === '2') {
            $pengajarQuery->where('type', 2);
        } else {
            $pengajarQuery->whereIn('type', [1, 2]);
        }
        $pengajarList = $pengajarQuery->orderBy('type', 'asc')->orderBy('name', 'asc')->get();
        $data['pengajarList'] = $pengajarList;
        $data['asdosList'] = $pengajarList; // Backward compatibility
        $data['kategori'] = $kategori;

        $selectedPengajar = null;
        if ($dosenId && $dosenId !== 'all') {
            $selectedPengajar = Dosen::find($dosenId);
        }
        $data['selectedPengajar'] = $selectedPengajar;
        $data['selectedAsdos'] = $selectedPengajar; // Compatibility

        $query = \App\Models\Akademik\PertemuanKuliah::with(['mataKuliah.programStudi', 'mataKuliah.dosen1', 'dosen', 'asdos', 'absensi']);

        if ($dosenId && $dosenId !== 'all') {
            $this->applyPengajarFilterToPertemuanQuery($query, (int)$dosenId);
        }

        if ($bulan && $bulan !== 'all') {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun && $tahun !== 'all') {
            $query->whereYear('tanggal', $tahun);
        }

        // Ambil semua data pertemuan tanpa paginasi untuk cetak
        $pertemuans = $query->orderBy('tanggal', 'asc')->get();
        $data['pertemuans'] = $pertemuans;
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['dosenId'] = $dosenId;
        $data['asdosId'] = $dosenId;

        $namaBulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $data['namaBulan'] = $namaBulan;
        if ($bulan === 'all') {
            $data['periodeText'] = 'Semua Bulan - Tahun ' . $tahun;
        } else {
            $data['periodeText'] = ($namaBulan[str_pad($bulan, 2, '0', STR_PAD_LEFT)] ?? $bulan) . ' ' . $tahun;
        }

        $rekapMetrics = $this->buildPengajarSummaryAndTotals($pengajarList, $pertemuans, $dosenId);

        $data['summary'] = $rekapMetrics['summary'];
        $data['grandTotalSesi'] = $rekapMetrics['grandTotalSesi'];
        $data['grandTotalOffline'] = $rekapMetrics['grandTotalOffline'];
        $data['grandTotalOnline'] = $rekapMetrics['grandTotalOnline'];
        $data['grandTotalTugas'] = $rekapMetrics['grandTotalTugas'];
        $data['totalPengajarAktif'] = $rekapMetrics['totalPengajarAktif'];
        $data['totalAsdosAktif'] = $rekapMetrics['totalPengajarAktif'];
        $data['totalMatkulDidampingi'] = $rekapMetrics['totalMatkulDidampingi'];

        return view('master.pengguna.rekap-asdos-print', $data);
    }

    /**
     * Terapkan filter pertemuan untuk pengajar tertentu (termasuk sebagai dosen pengganti dan asdos).
     */
    private function applyPengajarFilterToPertemuanQuery($query, int $selectedId): void
    {
        $query->where(function($q) use ($selectedId) {
            $q->where('dosen_id', $selectedId)
              ->orWhere('asdos_id', $selectedId)
              ->orWhere(function($legacyQ) use ($selectedId) {
                  $legacyQ->where(function($flagQ) {
                          $flagQ->where('is_dosen_pengganti', false)->orWhereNull('is_dosen_pengganti');
                      })
                      ->whereHas('dosen', function($dQ) {
                          $dQ->where('type', 2);
                      })
                      ->whereHas('mataKuliah', function($mkQ) use ($selectedId) {
                          $mkQ->where('dosen1_id', $selectedId)
                              ->orWhere('dosen2_id', $selectedId)
                              ->orWhere('dosen3_id', $selectedId);
                      });
              });
        });
    }

    /**
     * Hitung ringkasan kehadiran mengajar per dosen/asdos serta total keseluruhan.
     */
    private function buildPengajarSummaryAndTotals($pengajarList, $pertemuans, $dosenId): array
    {
        $summary = [];
        $grandTotalOffline = 0;
        $grandTotalOnline = 0;
        $grandTotalTugas = 0;

        foreach ($pengajarList as $p) {
            if ($dosenId !== 'all' && $p->id != $dosenId) continue;

            $isAsdos = (int)$p->raw_type === 2;

            if ($isAsdos) {
                $pPertemuans = $pertemuans->filter(function($meeting) use ($p) {
                    return $meeting->asdos_id == $p->id || $meeting->dosen_id == $p->id;
                });
            } else {
                $pPertemuans = $pertemuans->filter(function($meeting) use ($p) {
                    if ($meeting->dosen_id == $p->id) return true;
                    // Fallback hanya untuk data lama ketika dosen_id masih tercatat sebagai asdos
                    if (!$meeting->is_dosen_pengganti && $meeting->dosen && (int)$meeting->dosen->raw_type === 2) {
                        if ($meeting->mataKuliah && ($meeting->mataKuliah->dosen1_id == $p->id || $meeting->mataKuliah->dosen2_id == $p->id || $meeting->mataKuliah->dosen3_id == $p->id)) {
                            return true;
                        }
                    }
                    return false;
                });
            }

            $count = $pPertemuans->count();
            $offCount = $pPertemuans->where('metode', 'Offline')->count();
            $onCount = $pPertemuans->where('metode', 'Online')->count();
            $tgsCount = $pPertemuans->where('metode', 'Tugas')->count();
            $penggantiCount = $pPertemuans->filter(function($meeting) use ($p) {
                if ($meeting->dosen_id != $p->id) return false;
                if ($meeting->is_dosen_pengganti) return true;
                if ($meeting->mataKuliah && (int)($p->raw_type ?? 1) === 1) {
                    $assigned = array_filter([
                        $meeting->mataKuliah->dosen1_id,
                        $meeting->mataKuliah->dosen2_id,
                        $meeting->mataKuliah->dosen3_id,
                    ]);
                    return !empty($assigned) && !in_array($p->id, $assigned);
                }
                return false;
            })->count();
            $lastMeeting = $pPertemuans->sortByDesc('tanggal')->first();

            $grandTotalOffline += $offCount;
            $grandTotalOnline += $onCount;
            $grandTotalTugas += $tgsCount;

            $summary[$p->id] = [
                'pengajar' => $p,
                'asdos' => $p,
                'peran' => $isAsdos ? 'Asisten Dosen' : 'Dosen Pengampu',
                'raw_type' => (int)$p->raw_type,
                'total_sesi' => $count,
                'total_offline' => $offCount,
                'total_online' => $onCount,
                'total_tugas' => $tgsCount,
                'total_pengganti' => $penggantiCount,
                'terakhir_tugas' => $lastMeeting ? $lastMeeting->tanggal : null,
                'total_matkul' => $pPertemuans->pluck('mata_kuliah_id')->unique()->count()
            ];
        }

        return [
            'summary' => $summary,
            'grandTotalSesi' => count($pertemuans),
            'grandTotalOffline' => $grandTotalOffline,
            'grandTotalOnline' => $grandTotalOnline,
            'grandTotalTugas' => $grandTotalTugas,
            'totalPengajarAktif' => collect($summary)->where('total_sesi', '>', 0)->count(),
            'totalMatkulDidampingi' => $pertemuans->pluck('mata_kuliah_id')->unique()->count(),
        ];
    }

    public function deletePertemuan(Request $request, $id)
    {
        try {
            $info = PertemuanKuliah::cancelSessionAndSyncGrades((int) $id);
            $msg = "Sesi Pertemuan ke-{$info['pertemuan_ke']} ({$info['mata_kuliah']} - {$info['kelompok']}) berhasil dibatalkan.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'data' => $info,
                ]);
            }

            return redirect()->back()->with('success', $msg);
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membatalkan sesi: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal membatalkan sesi: ' . $e->getMessage());
        }
    }
}
