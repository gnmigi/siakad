<?php

namespace App\Http\Controllers\Private\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\Pengaturan\WebSetting;
use App\Models\Akademik\MataKuliah;
use App\Models\Akademik\PertemuanKuliah;
use App\Models\Akademik\AbsensiMahasiswa;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DosenAbsensiExport;

class AbsensiKelasController extends Controller
{
    public function index()
    {
        $user = Auth::guard('dosen')->user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Absensi Kelas";
        $data['pages'] = "Daftar Mata Kuliah";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $isAsdos = $user && (int)$user->raw_type === 2;
        $data['isAsdos'] = $isAsdos;

        if ($isAsdos) {
            $data['mataKuliah'] = MataKuliah::with(['programStudi'])
                ->orderBy('name', 'asc')
                ->get();
        } else {
            $data['mataKuliah'] = MataKuliah::with(['programStudi'])
                ->where(function($query) use ($user) {
                    $query->where('dosen1_id', $user->id)
                          ->orWhere('dosen2_id', $user->id)
                          ->orWhere('dosen3_id', $user->id);
                })
                ->orderBy('name', 'asc')
                ->get();
        }

        return view('central.backpage.dosen-absensi-kelas-index', $data, compact('user'));
    }

    public function show(Request $request, $mata_kuliah_id)
    {
        $user = Auth::guard('dosen')->user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Isi Absensi";
        $data['pages'] = "Absensi Mahasantri";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $isAsdos = $user && (int)$user->raw_type === 2;
        $data['isAsdos'] = $isAsdos;

        if ($isAsdos) {
            $mataKuliah = MataKuliah::with(['programStudi', 'dosen1', 'dosen2', 'dosen3'])->findOrFail($mata_kuliah_id);
        } else {
            $mataKuliah = MataKuliah::with(['programStudi', 'dosen1', 'dosen2', 'dosen3'])
                ->where('id', $mata_kuliah_id)
                ->where(function($query) use ($user) {
                    $query->where('dosen1_id', $user->id)->orWhere('dosen2_id', $user->id)->orWhere('dosen3_id', $user->id);
                })->firstOrFail();
        }
        $data['asistenDosenList'] = \App\Models\Dosen::where('type', 2)->orderBy('name', 'asc')->get();

        $excludedDosenIds = array_filter([
            $mataKuliah->dosen1_id,
            $mataKuliah->dosen2_id,
            $mataKuliah->dosen3_id,
        ]);
        $data['dosenPenggantiList'] = \App\Models\Dosen::where('type', 1)
            ->when(!empty($excludedDosenIds), function($q) use ($excludedDosenIds) {
                $q->whereNotIn('id', $excludedDosenIds);
            })
            ->orderBy('name', 'asc')
            ->get();

        $data['mataKuliah'] = $mataKuliah;

        // TANGKAP TOGGLE KRS
        $onlyKrs = $request->query('krs_only') == '1';
        $data['krs_only'] = $onlyKrs;

        // PANGGIL MAHASISWA DENGAN FILTER KRS
        $mahasiswaList = $this->getMahasiswaDataByMataKuliah($mata_kuliah_id, $onlyKrs);

        $groupedMahasiswa = $mahasiswaList->map(function ($mhs) {
            $mhs->status_absen = 'Hadir';
            $kelas = $mhs->kelas_name ?? 'Tanpa Kelas';
            $semester = $mhs->semester ? ' (Semester Aktif ' . $mhs->semester . ')' : '';
            $mhs->kelompok = $kelas . $semester;
            return $mhs;
        })->groupBy('kelompok')->sortBy(function ($mhsList, $kelompok) {
            $upper = strtoupper($kelompok);
            if (str_contains($upper, 'REG A') || str_contains($upper, 'REGULER A')) {
                return '0_' . $kelompok;
            }
            return '1_' . $kelompok;
        });

        // Tentukan kelas terpilih berdasarkan query ?kelompok= (exact atau nama dasar kelas),
        // jika tidak ada, pilih otomatis kelas yang semester aktifnya paling sesuai dengan semester mata kuliah
        $selectedKelompokParam = $request->query('kelompok');
        $selectedKelompok = $groupedMahasiswa->keys()->first();
        $matchedByParam = false;
        if ($selectedKelompokParam && $groupedMahasiswa->isNotEmpty()) {
            if ($groupedMahasiswa->has($selectedKelompokParam)) {
                $selectedKelompok = $selectedKelompokParam;
                $matchedByParam = true;
            } else {
                $cleanParam = explode(' (', $selectedKelompokParam)[0];
                $matchedKey = $groupedMahasiswa->keys()->first(function ($k) use ($cleanParam) {
                    return explode(' (', $k)[0] === $cleanParam;
                });
                if ($matchedKey) {
                    $selectedKelompok = $matchedKey;
                    $matchedByParam = true;
                }
            }
        }

        if (!$matchedByParam && $groupedMahasiswa->isNotEmpty()) {
            $mkSemester = $mataKuliah->semester ? (int) $mataKuliah->semester : null;
            if ($mkSemester) {
                $selectedKelompok = $groupedMahasiswa->sortBy(function ($mhsList, $kelompok) use ($mkSemester) {
                    $firstMhs = $mhsList->first();
                    $mhsSem = $firstMhs && $firstMhs->semester ? (int) $firstMhs->semester : 999;

                    if ($mhsSem === $mkSemester) {
                        $semRank = 0;
                    } elseif ($mhsSem > $mkSemester) {
                        $semRank = 100 + ($mhsSem - $mkSemester);
                    } else {
                        $semRank = 500 + ($mkSemester - $mhsSem);
                    }

                    $upper = strtoupper($kelompok);
                    $regRank = (str_contains($upper, 'REG A') || str_contains($upper, 'REGULER A')) ? 0 : 1;

                    return sprintf('%04d_%d_%s', $semRank, $regRank, $kelompok);
                })->keys()->first();
            }
        }
        $selectedKelompokClean = $selectedKelompok ? explode(' (', $selectedKelompok)[0] : '';

        // Ambil nama kelompok/kelas yang sudah absen di tiap pertemuan
        $meetingGroups = PertemuanKuliah::where('mata_kuliah_id', $mata_kuliah_id)
            ->select('pertemuan_ke', 'kelompok')
            ->get()
            ->groupBy('pertemuan_ke')
            ->map(function($meetings) {
                return $meetings->pluck('kelompok')->toArray();
            })
            ->toArray();

        // Jika ?pertemuan_ke= tidak dikirim eksplisit, otomatis pilih pertemuan berikutnya yang belum diabsen untuk kelas terpilih
        if ($request->filled('pertemuan_ke')) {
            $pertemuan_ke = max(1, min(14, (int) $request->query('pertemuan_ke')));
        } else {
            $pertemuan_ke = 14;
            for ($i = 1; $i <= 14; $i++) {
                $savedForMeeting = $meetingGroups[$i] ?? [];
                $alreadySaved = false;
                if ($selectedKelompokClean !== '') {
                    foreach ($savedForMeeting as $g) {
                        if (explode(' (', (string) $g)[0] === $selectedKelompokClean) {
                            $alreadySaved = true;
                            break;
                        }
                    }
                }
                if (!$alreadySaved) {
                    $pertemuan_ke = $i;
                    break;
                }
            }
        }
        $data['pertemuan_ke'] = $pertemuan_ke;

        $pertemuansRaw = PertemuanKuliah::with('dosen')
            ->where('mata_kuliah_id', $mata_kuliah_id)
            ->where('pertemuan_ke', $pertemuan_ke)
            ->get();

        $pertemuans = collect();
        foreach ($groupedMahasiswa as $kelompok => $mhsList) {
            $cleanKelompok = explode(' (', $kelompok)[0];

            // Try exact match first
            $match = $pertemuansRaw->where('kelompok', $kelompok)->first();

            // Fallback: match by base class name
            if (!$match) {
                $match = $pertemuansRaw->first(function($p) use ($cleanKelompok) {
                    return explode(' (', $p->kelompok ?? '')[0] === $cleanKelompok;
                });
            }

            if ($match) {
                $pertemuans->put($kelompok, $match);
            }
        }

        // Ambil absensi per pertemuan kelas masing-masing agar tidak bercampur antar kelas
        $absensiByPertemuan = collect();
        if ($pertemuans->isNotEmpty()) {
            $absensiByPertemuan = AbsensiMahasiswa::whereIn('pertemuan_id', $pertemuans->pluck('id')->unique())
                ->get()
                ->groupBy('pertemuan_id');
        }

        foreach ($groupedMahasiswa as $kelompok => $mhsList) {
            $matchPertemuan = $pertemuans->get($kelompok);
            $statusMap = $matchPertemuan
                ? ($absensiByPertemuan->get($matchPertemuan->id)?->pluck('status', 'mahasiswa_id') ?? collect())
                : collect();

            foreach ($mhsList as $mhs) {
                $mhs->status_absen = $statusMap->get($mhs->id, 'Hadir');
            }
        }

        $data['pertemuans'] = $pertemuans;
        $data['groupedMahasiswa'] = $groupedMahasiswa;
        $data['selectedKelompok'] = $selectedKelompok;
        $data['selectedKelompokClean'] = $selectedKelompokClean;
        $data['meetingGroups'] = $meetingGroups;
        $data['totalGroups'] = count($groupedMahasiswa);

        return view('central.backpage.dosen-absensi-kelas-show', $data, compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'pertemuan_ke' => 'required|integer|min:1|max:14',
            'kelompok' => 'required|string',
            'tanggal' => 'required|date',
            'materi' => 'nullable|string',
            'metode' => 'nullable|string|in:Offline,Online,Tugas',
            'dosen_id' => 'nullable|exists:dosens,id',
            'dosen_pengganti_id' => 'nullable|required_if:is_dosen_pengganti,1|exists:dosens,id',
            'is_dosen_pengganti' => 'nullable|boolean',
            'asdos_id' => 'nullable|exists:dosens,id',
            'absensi' => 'required|array',
        ]);

        $user = Auth::guard('dosen')->user();
        $syncNilai = $request->has('sync_nilai');

        try {
            DB::beginTransaction();

            $cleanKelompok = explode(' (', $request->kelompok)[0];

            // Find existing meeting by exact name or matching base class name
            $pertemuan = PertemuanKuliah::where('mata_kuliah_id', $request->mata_kuliah_id)
                ->where('pertemuan_ke', $request->pertemuan_ke)
                ->where(function($q) use ($request, $cleanKelompok) {
                    $q->where('kelompok', $request->kelompok)
                      ->orWhere('kelompok', 'like', $cleanKelompok . ' %')
                      ->orWhere('kelompok', $cleanKelompok);
                })
                ->first();

            $metode = in_array($request->input('metode'), ['Offline', 'Online', 'Tugas']) ? $request->input('metode') : 'Offline';
            $matkul = MataKuliah::find($request->mata_kuliah_id);
            $isUserAsdos = $user && (int)$user->raw_type === 2;

            // Tentukan Dosen Pengampu Utama atau Dosen Pengganti (jangan sampai tertimpa akun Asdos kecuali dipilih sebagai pengganti)
            $isDosenPengganti = $request->boolean('is_dosen_pengganti');
            if ($isDosenPengganti && $request->filled('dosen_pengganti_id')) {
                $dosenId = $request->input('dosen_pengganti_id');
            } else {
                $isDosenPengganti = false;
                $dosenId = $request->input('dosen_id');
            }
            if (!$dosenId && $request->input('petugas_id')) {
                $petugasObj = \App\Models\Dosen::find($request->input('petugas_id'));
                if ($petugasObj && (int)$petugasObj->raw_type === 1) {
                    $dosenId = $petugasObj->id;
                }
            }
            if (!$dosenId) {
                if ($isUserAsdos) {
                    $dosenId = $matkul ? ($matkul->dosen1_id ?: $matkul->dosen2_id ?: $matkul->dosen3_id) : null;
                } else {
                    $dosenId = $user->id;
                }
            }
            if (!$dosenId && $matkul) {
                $dosenId = $matkul->dosen1_id;
            }

            // Tentukan Asisten Dosen (asdos_id)
            $asdosId = $request->input('asdos_id');
            if (!$asdosId && $isUserAsdos) {
                $asdosId = $user->id;
            } elseif (!$asdosId && $request->input('petugas_id')) {
                $petugasObj = \App\Models\Dosen::find($request->input('petugas_id'));
                if ($petugasObj && (int)$petugasObj->raw_type === 2) {
                    $asdosId = $petugasObj->id;
                }
            }
            if ($asdosId && $asdosId == $dosenId) {
                $asdosId = null;
            }

            $meetingData = [
                'kelompok' => $request->kelompok,
                'dosen_id' => $dosenId,
                'asdos_id' => $asdosId,
                'is_dosen_pengganti' => $isDosenPengganti,
                'tanggal' => $request->tanggal,
                'materi' => $request->materi,
                'metode' => $metode,
                'status' => 'Selesai'
            ];

            $isExistingPertemuan = (bool) $pertemuan;

            if ($pertemuan) {
                // Update the existing record and update kelompok name to the current one
                $pertemuan->update($meetingData);
            } else {
                // Create a new meeting
                $meetingData['mata_kuliah_id'] = $request->mata_kuliah_id;
                $meetingData['pertemuan_ke'] = $request->pertemuan_ke;
                $pertemuan = PertemuanKuliah::create($meetingData);
            }

            foreach ($request->absensi as $mahasiswa_id => $status) {
                AbsensiMahasiswa::updateOrCreate(
                    ['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswa_id],
                    ['status' => $status]
                );

                if ($syncNilai) {
                    $cleanKel = explode(' (', $request->kelompok)[0];
                    $pertemuanIds = PertemuanKuliah::where('mata_kuliah_id', $request->mata_kuliah_id)
                        ->where(function($q) use ($request, $cleanKel) {
                            $q->where('kelompok', $request->kelompok)
                              ->orWhere('kelompok', 'like', $cleanKel . ' %')
                              ->orWhere('kelompok', $cleanKel);
                        })
                        ->pluck('id');

                    $totalHadir = AbsensiMahasiswa::whereIn('pertemuan_id', $pertemuanIds)
                        ->where('mahasiswa_id', $mahasiswa_id)
                        ->where('status', 'Hadir')
                        ->count();

                    $totalMeetings = count($pertemuanIds);
                    $persentaseKehadiran = ($totalMeetings > 0) ? round(($totalHadir / $totalMeetings) * 100, 2) : 100;
                    $this->syncToNilai($request->mata_kuliah_id, $mahasiswa_id, $user->id, $persentaseKehadiran);
                }
            }

            DB::commit();

            $statusCounts = array_count_values($request->absensi);
            $mkLabel = $matkul ? (($matkul->code ? $matkul->code . ' - ' : '') . $matkul->name) : ('MK #' . $request->mata_kuliah_id);
            $logAction = $isExistingPertemuan ? 'update' : 'create';
            $logPrefix = $isExistingPertemuan ? 'Memperbarui Absensi' : 'Mengisi Absensi';
            $logDesc = sprintf(
                '%s %s — %s, Pertemuan Ke-%d (%s, %s) | H:%d S:%d I:%d A:%d',
                $logPrefix,
                $mkLabel,
                $request->kelompok,
                (int) $request->pertemuan_ke,
                $metode,
                date('d/m/Y', strtotime($request->tanggal)),
                $statusCounts['Hadir'] ?? 0,
                $statusCounts['Sakit'] ?? 0,
                $statusCounts['Izin'] ?? 0,
                $statusCounts['Alpa'] ?? 0
            );
            \App\Services\LogAktivitasService::logEntry($logAction, $pertemuan, $logDesc, [
                'mata_kuliah' => $mkLabel,
                'kelompok' => $request->kelompok,
                'pertemuan_ke' => (int) $request->pertemuan_ke,
                'metode' => $metode,
                'tanggal' => $request->tanggal,
                'rekap_status' => [
                    'Hadir' => $statusCounts['Hadir'] ?? 0,
                    'Sakit' => $statusCounts['Sakit'] ?? 0,
                    'Izin' => $statusCounts['Izin'] ?? 0,
                    'Alpa' => $statusCounts['Alpa'] ?? 0,
                ],
                'sync_nilai' => $syncNilai,
            ]);

            return redirect()->route('dosen.absensi-kelas.show', [
                'mata_kuliah_id' => $request->mata_kuliah_id,
                'pertemuan_ke' => $request->pertemuan_ke,
                'kelompok' => $request->kelompok,
                'krs_only' => $request->input('krs_only', 0),
            ])->with('success', 'Absensi ' . $request->kelompok . ' berhasil disimpan!' . ($syncNilai ? ' (Nilai Keaktifan Disinkronkan)' : ''));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error simpan absensi UI: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan.')->withInput();
        }
    }

    private function syncToNilai($mkId, $mhsId, $dsnId, $skorKeaktifan)
    {
        \App\Models\NilaiMahasiswa::syncParticipationScore(
            (int) $mkId,
            (int) $mhsId,
            (int) $dsnId,
            (float) $skorKeaktifan
        );
    }

    // FUNGSI INI SUDAH DILENGKAPI FILTER KRS YANG SUPER KETAT
    private function getMahasiswaDataByMataKuliah($mataKuliahId, $onlyKrs = false)
    {
        $mataKuliah = MataKuliah::find($mataKuliahId);
        if (!$mataKuliah) return collect([]);

        $mahasiswaList = collect();

        // 1. Ambil mahasiswa aktif berdasarkan saklar KRS / Prodi
        if ($onlyKrs && DB::getSchemaBuilder()->hasTable('krs_detail_mahasiswa')) {
            $mahasiswaList = DB::table('krs_detail_mahasiswa as kd')
                ->join('krs_mahasiswa as km', 'kd.krs_mahasiswa_id', '=', 'km.id')
                ->join('mahasiswas as m', 'km.mahasiswa_id', '=', 'm.id')
                ->leftJoin('kelas as kl', 'm.kelas_id', '=', 'kl.id')
                ->where('kd.mata_kuliah_id', $mataKuliahId)
                ->whereNotNull('m.name')
                ->whereIn('km.status', ['submitted', 'approved'])
                ->select('m.id', 'm.name', 'm.numb_nim as nim', 'kl.name as kelas_name', 'm.semester')
                ->distinct()
                ->get();
        } else {
            // JIKA SAKLAR OFF: Ambil mahasantri yang semester aktifnya sama dengan atau lebih tinggi dari semester matkul
            $query = DB::table('mahasiswas as m')
                ->leftJoin('program_studis as ps', 'm.prodi_id', '=', 'ps.id')
                ->leftJoin('kelas as kl', 'm.kelas_id', '=', 'kl.id')
                ->where('m.prodi_id', $mataKuliah->prodi_id)
                ->whereNotNull('m.name');

            if ($mataKuliah->semester) {
                $query->where('m.semester', '>=', $mataKuliah->semester);
            }

            $mahasiswaList = $query->select('m.id', 'm.name', 'm.numb_nim as nim', 'kl.name as kelas_name', 'm.semester')
                ->get();

            if ($mahasiswaList->isEmpty() && DB::getSchemaBuilder()->hasTable('krs_detail_mahasiswa')) {
                $mahasiswaList = DB::table('krs_detail_mahasiswa as kd')
                    ->join('krs_mahasiswa as km', 'kd.krs_mahasiswa_id', '=', 'km.id')
                    ->join('mahasiswas as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->leftJoin('kelas as kl', 'm.kelas_id', '=', 'kl.id')
                    ->where('kd.mata_kuliah_id', $mataKuliahId)
                    ->whereNotNull('m.name')
                    ->select('m.id', 'm.name', 'm.numb_nim as nim', 'kl.name as kelas_name', 'm.semester')
                    ->distinct()
                    ->get();
            }
        }

        // 2. Ambil mahasiswa yang sudah memiliki riwayat absensi di mata kuliah ini (agar data lama/riwayat tidak hilang)
        if (DB::getSchemaBuilder()->hasTable('pertemuan_kuliahs') && DB::getSchemaBuilder()->hasTable('absensi_mahasiswas')) {
            $historicalStudents = DB::table('absensi_mahasiswas as am')
                ->join('pertemuan_kuliahs as pk', 'am.pertemuan_id', '=', 'pk.id')
                ->join('mahasiswas as m', 'am.mahasiswa_id', '=', 'm.id')
                ->leftJoin('kelas as kl', 'm.kelas_id', '=', 'kl.id')
                ->where('pk.mata_kuliah_id', $mataKuliahId)
                ->whereNotNull('m.name')
                ->select('m.id', 'm.name', 'm.numb_nim as nim', 'kl.name as kelas_name', 'm.semester')
                ->distinct()
                ->get();

            if ($historicalStudents->isNotEmpty()) {
                $mahasiswaList = $mahasiswaList->merge($historicalStudents)->unique('id');
            }
        }

        // 3. Urutkan kembali berdasarkan nama kelas dan NIM
        return $mahasiswaList->sortBy(function($m) {
            return ($m->kelas_name ?? 'ZZZ') . '-' . ($m->nim ?? '9999999999');
        })->values();
    }

    public function rekap(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $data['webs'] = WebSetting::getSettings();
        $data['spref'] = $user ? $user->prefix : '';
        $data['menus'] = "Rekap Absensi";
        $data['pages'] = "Rekap Kehadiran Mahasantri";
        $data['academy'] = $data['webs']->school_apps . ' oleh ' . $data['webs']->school_name;

        $mataKuliahId = $request->query('mata_kuliah_id');
        $kelompokPilih = $request->query('kelompok');

        $isAsdos = $user && (int)$user->raw_type === 2;
        $data['isAsdos'] = $isAsdos;

        if ($isAsdos) {
            $data['mataKuliahList'] = MataKuliah::with(['programStudi'])->orderBy('name', 'asc')->get();
        } else {
            $data['mataKuliahList'] = MataKuliah::where(function($query) use ($user) {
                $query->where('dosen1_id', $user->id)->orWhere('dosen2_id', $user->id)->orWhere('dosen3_id', $user->id);
            })->get();
        }

        $data['selectedMatkul'] = null;
        $data['groupedMahasiswa'] = collect();
        $data['rekapData'] = [];
        $data['kelompokPilih'] = 'all';

        if ($mataKuliahId) {
            $data['selectedMatkul'] = $data['mataKuliahList']->where('id', $mataKuliahId)->first();

            // TANGKAP TOGGLE KRS
            $onlyKrs = $request->query('krs_only') == '1';
            $data['krs_only'] = $onlyKrs;

            $mahasiswaList = $this->getMahasiswaDataByMataKuliah($mataKuliahId, $onlyKrs);

            $data['groupedMahasiswa'] = $mahasiswaList->map(function ($mhs) {
                $kelas = $mhs->kelas_name ?? 'Tanpa Kelas';
                $semester = $mhs->semester ? ' (Semester Aktif ' . $mhs->semester . ')' : '';
                $mhs->kelompok = $kelas . $semester;
                return $mhs;
            })->groupBy('kelompok');

            if (!$kelompokPilih && $data['groupedMahasiswa']->isNotEmpty()) {
                $kelompokPilih = $data['groupedMahasiswa']->keys()->sortBy(function($key) {
                    preg_match('/Semester (?:Aktif )?(\d+)/', $key, $matches);
                    return isset($matches[1]) ? (int)$matches[1] : 99;
                })->first();
            } elseif (!$kelompokPilih) {
                $kelompokPilih = 'all';
            }

            $data['kelompokPilih'] = $kelompokPilih;

            $pertemuans = PertemuanKuliah::with(['dosen', 'asdos', 'mataKuliah.dosen1'])->where('mata_kuliah_id', $mataKuliahId)->get();
            $data['pertemuansList'] = $pertemuans;
            $absensiData = [];
            if ($pertemuans->isNotEmpty()) {
                $absensiData = AbsensiMahasiswa::whereIn('pertemuan_id', $pertemuans->pluck('id'))->get();
            }

            $rekap = [];
            foreach ($mahasiswaList as $mhs) {
                if ($kelompokPilih != 'all' && $mhs->kelompok != $kelompokPilih) continue;

                $rekap[$mhs->id] = [
                    'mhs' => $mhs,
                    'pertemuan' => array_fill(1, 14, '-'),
                    'total_hadir' => 0,
                ];
            }

            foreach ($absensiData as $absen) {
                $pertemuan = $pertemuans->where('id', $absen->pertemuan_id)->first();
                if ($pertemuan && isset($rekap[$absen->mahasiswa_id])) {
                    $mhsBaseKelas = $rekap[$absen->mahasiswa_id]['mhs']->kelas_name ?? '';
                    $cleanPertemuanKelompok = explode(' (', $pertemuan->kelompok ?? '')[0];
                    $cleanKelompokPilih = $kelompokPilih != 'all' ? explode(' (', $kelompokPilih)[0] : 'all';

                    if ($kelompokPilih == 'all' ||
                        $pertemuan->kelompok == $kelompokPilih ||
                        $cleanPertemuanKelompok == $cleanKelompokPilih ||
                        (!empty($mhsBaseKelas) && $cleanPertemuanKelompok == $mhsBaseKelas)
                    ) {
                        $statusKode = '-';
                        if($absen->status == 'Hadir') { $statusKode = 'H'; $rekap[$absen->mahasiswa_id]['total_hadir']++; }
                        elseif($absen->status == 'Sakit') $statusKode = 'S';
                        elseif($absen->status == 'Izin') $statusKode = 'I';
                        elseif($absen->status == 'Alpa') $statusKode = 'A';

                        $rekap[$absen->mahasiswa_id]['pertemuan'][$pertemuan->pertemuan_ke] = $statusKode;
                    }
                }
            }

            foreach($rekap as $id => $dataRekap) {
                $studentGroup = $dataRekap['mhs']->kelompok;
                $cleanStudentGroup = explode(' (', $studentGroup)[0];
                $groupPertemuanCount = $pertemuans->filter(function($p) use ($studentGroup, $cleanStudentGroup) {
                    $cleanP = explode(' (', $p->kelompok ?? '')[0];
                    return $p->kelompok == $studentGroup || $cleanP == $cleanStudentGroup;
                })->count();
                $rekap[$id]['persentase'] = ($groupPertemuanCount > 0)
                    ? round(($dataRekap['total_hadir'] / $groupPertemuanCount) * 100, 0)
                    : 100;
            }

            $data['rekapDataByKelas'] = collect($rekap)->groupBy(function($item) {
                return $item['mhs']->kelompok;
            });
        }

        return view('central.backpage.dosen-absensi-kelas-rekap', $data, compact('user'));
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::guard('dosen')->user();
        $mataKuliahId = $request->query('mata_kuliah_id');
        $kelompokPilih = $request->query('kelompok', 'all');

        // TANGKAP TOGGLE KRS
        $onlyKrs = $request->query('krs_only') == '1';

        if (!$mataKuliahId) return back()->with('error', 'Pilih mata kuliah terlebih dahulu.');

        $matkul = MataKuliah::findOrFail($mataKuliahId);
        $mahasiswaList = $this->getMahasiswaDataByMataKuliah($mataKuliahId, $onlyKrs);

        $groupedMahasiswa = $mahasiswaList->map(function ($mhs) {
            $kelas = $mhs->kelas_name ?? 'Tanpa Kelas';
            $semester = $mhs->semester ? ' (Semester Aktif ' . $mhs->semester . ')' : '';
            $mhs->kelompok = $kelas . $semester;
            return $mhs;
        });

        $pertemuans = PertemuanKuliah::with('dosen')->where('mata_kuliah_id', $mataKuliahId)->get();
            $data['pertemuansList'] = $pertemuans;
        $absensiData = $pertemuans->isNotEmpty() ? AbsensiMahasiswa::whereIn('pertemuan_id', $pertemuans->pluck('id'))->get() : collect();

        $rekap = [];
        foreach ($mahasiswaList as $mhs) {
            $cleanMhsKelompok = explode(' (', $mhs->kelompok)[0];
            $cleanKelompokPilih = $kelompokPilih != 'all' ? explode(' (', $kelompokPilih)[0] : 'all';
            if ($kelompokPilih != 'all' && $mhs->kelompok != $kelompokPilih && $cleanMhsKelompok != $cleanKelompokPilih) continue;
            $rekap[$mhs->id] = ['mhs' => $mhs, 'pertemuan' => array_fill(1, 14, ''), 'total_hadir' => 0];
        }

        foreach ($absensiData as $absen) {
            $pertemuan = $pertemuans->where('id', $absen->pertemuan_id)->first();
            if ($pertemuan && isset($rekap[$absen->mahasiswa_id])) {
                $mhsBaseKelas = $rekap[$absen->mahasiswa_id]['mhs']->kelas_name ?? '';
                $cleanPertemuanKelompok = explode(' (', $pertemuan->kelompok ?? '')[0];
                $cleanKelompokPilih = $kelompokPilih != 'all' ? explode(' (', $kelompokPilih)[0] : 'all';

                if ($kelompokPilih == 'all' ||
                    $pertemuan->kelompok == $kelompokPilih ||
                    $cleanPertemuanKelompok == $cleanKelompokPilih ||
                    (!empty($mhsBaseKelas) && $cleanPertemuanKelompok == $mhsBaseKelas)
                ) {
                    $s = '';
                    if($absen->status == 'Hadir') { $s = 'H'; $rekap[$absen->mahasiswa_id]['total_hadir']++; }
                    elseif($absen->status == 'Sakit') $s = 'S';
                    elseif($absen->status == 'Izin') $s = 'I';
                    elseif($absen->status == 'Alpa') $s = 'A';
                    $rekap[$absen->mahasiswa_id]['pertemuan'][$pertemuan->pertemuan_ke] = $s;
                }
            }
        }

        foreach($rekap as $id => $dataRekap) {
            $studentGroup = $dataRekap['mhs']->kelompok;
            $cleanStudentGroup = explode(' (', $studentGroup)[0];
            $groupPertemuanCount = $pertemuans->filter(function($p) use ($studentGroup, $cleanStudentGroup) {
                $cleanP = explode(' (', $p->kelompok ?? '')[0];
                return $p->kelompok == $studentGroup || $cleanP == $cleanStudentGroup;
            })->count();
            $rekap[$id]['persentase'] = ($groupPertemuanCount > 0)
                ? round(($dataRekap['total_hadir'] / $groupPertemuanCount) * 100, 0)
                : 100;
        }

        // ==========================================
        // TAMBAHKAN PENGECEKAN ANTI-CRASH DISINI
        // ==========================================
        if (empty($rekap)) {
            return back()->with('error', 'Gagal Download: Tidak ada data mahasantri (KRS Aktif) di kelas ini. Pastikan KRS sudah disetujui Admin.');
        }

        $dataExport = [
            'dosen' => $user,
            'matkul' => $matkul,
            'rekapDataByKelas' => collect($rekap)->groupBy(function($item) { return $item['mhs']->kelompok; })
        ];

        $safeKelompok = $kelompokPilih === 'all' ? 'Semua_Kelas' : preg_replace('/[^A-Za-z0-9\-]/', '_', $kelompokPilih);
        $namaFile = 'Absensi_' . str_replace(' ', '_', $matkul->name) . '_' . $safeKelompok . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DosenAbsensiExport($dataExport), $namaFile);
    }

    public function importExcel(Request $request)
    {
        // Tetap sama seperti kode sebelumnya (sudah ada di sistem kamu)
        $request->validate(['mata_kuliah_id' => 'required|exists:mata_kuliahs,id', 'file_excel' => 'required|file|mimes:xlsx,xls']);
        $user = Auth::guard('dosen')->user();
        $mataKuliahId = $request->mata_kuliah_id;
        $syncNilai = $request->has('sync_nilai');

        $mataKuliah = MataKuliah::where('id', $mataKuliahId)->where(function($q) use ($user) {
            $q->where('dosen1_id', $user->id)->orWhere('dosen2_id', $user->id)->orWhere('dosen3_id', $user->id);
        })->firstOrFail();

        try {
            $sheets = \Maatwebsite\Excel\Facades\Excel::toArray([], $request->file('file_excel'));
            if (empty($sheets)) return back()->with('error', 'File Excel kosong.');

            $successCount = 0;
            DB::beginTransaction();

            foreach ($sheets as $rows) {
                for ($i = 6; $i < count($rows); $i++) {
                    $row = $rows[$i];
                    $nim = trim((string)($row[2] ?? ''));
                    if (empty($nim)) continue;

                    $mahasiswa = \App\Models\Mahasantri::with('kelas')->where('numb_nim', $nim)->first();
                    if (!$mahasiswa) continue;

                    $kelompok = ($mahasiswa->kelas->name ?? 'Tanpa Kelas') . ($mahasiswa->semester ? ' (Semester Aktif ' . $mahasiswa->semester . ')' : '');
                    $totalHadir = 0;
                    $totalValidMeetings = 0;

                    for ($p = 1; $p <= 14; $p++) {
                        $colIndex = $p + 2;
                        $statusKode = strtoupper(trim((string)($row[$colIndex] ?? '')));

                        $status = null;
                        if ($statusKode === 'H') { $status = 'Hadir'; $totalHadir++; $totalValidMeetings++; }
                        elseif ($statusKode === 'S') { $status = 'Sakit'; $totalValidMeetings++; }
                        elseif ($statusKode === 'I') { $status = 'Izin'; $totalValidMeetings++; }
                        elseif ($statusKode === 'A') { $status = 'Alpa'; $totalValidMeetings++; }

                        if ($status) {
                            $cleanKelompok = explode(' (', $kelompok)[0];
                            $pertemuan = PertemuanKuliah::where('mata_kuliah_id', $mataKuliahId)
                                ->where('pertemuan_ke', $p)
                                ->where(function($q) use ($kelompok, $cleanKelompok) {
                                    $q->where('kelompok', $kelompok)
                                      ->orWhere('kelompok', 'like', $cleanKelompok . ' %')
                                      ->orWhere('kelompok', $cleanKelompok);
                                })
                                ->first();

                            if ($pertemuan) {
                                $pertemuan->update([
                                    'kelompok' => $kelompok,
                                    'dosen_id' => $user->id,
                                    'tanggal' => date('Y-m-d'),
                                    'status' => 'Selesai'
                                ]);
                            } else {
                                $pertemuan = PertemuanKuliah::create([
                                    'mata_kuliah_id' => $mataKuliahId,
                                    'pertemuan_ke' => $p,
                                    'kelompok' => $kelompok,
                                    'dosen_id' => $user->id,
                                    'tanggal' => date('Y-m-d'),
                                    'status' => 'Selesai'
                                ]);
                            }

                            AbsensiMahasiswa::updateOrCreate(
                                ['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswa->id],
                                ['status' => $status]
                            );
                        }
                    }

                    if ($syncNilai) {
                        $persentaseKehadiran = ($totalValidMeetings > 0) ? round(($totalHadir / $totalValidMeetings) * 100, 2) : 100;
                        $this->syncToNilai($mataKuliahId, $mahasiswa->id, $user->id, $persentaseKehadiran);
                    }
                    $successCount++;
                }
            }

            DB::commit();
            $msg = "Upload sukses! Kehadiran $successCount mahasantri diperbarui.";
            if ($syncNilai) $msg .= " (Sistem telah mensinkronisasi nilai Keaktifan).";

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Upload Excel Absensi Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
