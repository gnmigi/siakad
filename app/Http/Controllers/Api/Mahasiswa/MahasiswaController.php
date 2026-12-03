<?php

namespace App\Http\Controllers\Api\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasantri;
use App\Models\Mahasantri\KrsMahasiswa;
use App\Models\Mahasantri\KrsDetailMahasiswa;
use App\Models\Akademik\JadwalKuliah;
use App\Models\Akademik\MataKuliah;
use App\Models\Akademik\TahunAkademik;
use App\Models\NilaiMahasiswa;
use App\Models\Keuangan\TagihanKuliah;
use App\Models\Keuangan\PaymentTransaction;

class MahasiswaController extends Controller
{
    private const DAY_ORDER = [
        'Senin' => 1,
        'Selasa' => 2,
        'Rabu' => 3,
        'Kamis' => 4,
        'Jumat' => 5,
        'Sabtu' => 6,
        'Minggu' => 7,
    ];

    /**
     * Get Mahasiswa Profile
     */
    public function getProfile(Request $request)
    {
        $user = $request->user();
        $user->load(['prodi', 'kelas', 'taka', 'dosenPenasehat']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'nim' => $user->numb_nim ?? '-',
                'photo' => $user->photo,
                'prodi' => $user->prodi->name ?? '-',
                'kelas' => $user->kelas->name ?? '-',
                'semester' => (int) ($user->semester ?? 1),
                'tahun_akademik' => $user->taka->name ?? '-',
                'status' => $user->type,
                'is_terminal' => $user->isTerminal(),
                'deposit_balance' => (float) ($user->deposit_balance ?? 0),
                'dosen_penasehat' => $user->dosenPenasehat->name ?? '-',
            ]
        ]);
    }

    /**
     * Get Dashboard Summary for Mahasiswa
     */
    public function getDashboard(Request $request)
    {
        $user = $request->user();
        $user->load(['prodi', 'kelas', 'taka', 'dosenPenasehat']);

        $allTagihan = TagihanKuliah::where('mahasiswa_id', $user->id)->get();

        $tagihanPending = $allTagihan
            ->filter(fn ($t) => in_array(strtolower((string) $t->status), ['pending', 'cicilan'], true))
            ->sum(function ($t) {
                if ($t->remaining_amount !== null) {
                    return max((float) $t->remaining_amount, 0);
                }
                return max((float) $t->amount - (float) ($t->paid_amount ?? 0), 0);
            });

        $txPaid = PaymentTransaction::where('mahasiswa_id', $user->id)
            ->whereIn('status', ['paid', 'verified', 'sukses'])
            ->sum(DB::raw('COALESCE(NULLIF(paid_amount, 0), total_amount, amount, 0)'));
        $tagihanPaid = $allTagihan->sum(fn ($t) => (float) ($t->paid_amount ?? 0));
        $totalTerbayar = max((float) $txPaid, (float) $tagihanPaid);

        // Calculate actual statistics
        $totalMataKuliah = 0;
        $tugasPending = 0;
        $kehadiran = 0;
        $mataKuliahIds = collect();

        $currentTahunAkademik = TahunAkademik::where('status', 'Aktif')->first();
        if ($currentTahunAkademik) {
            $currentKrs = KrsMahasiswa::where('mahasiswa_id', $user->id)
                ->where('tahun_akademik_id', $currentTahunAkademik->id)
                ->where('semester', $user->semester)
                ->first();

            if (!$currentKrs) {
                $currentKrs = KrsMahasiswa::where('mahasiswa_id', $user->id)
                    ->where('status', 'approved')
                    ->orderBy('semester', 'desc')
                    ->first();
            }

            if ($currentKrs) {
                $krsDetails = KrsDetailMahasiswa::where('krs_mahasiswa_id', $currentKrs->id)->get();
                $totalMataKuliah = $krsDetails->count();
                $mataKuliahIds = $krsDetails->pluck('mata_kuliah_id');

                // 1. Calculate Kehadiran (Attendance Percentage)
                $kelasName = $user->kelas->name ?? '';
                if ($mataKuliahIds->isNotEmpty() && !empty($kelasName)) {
                    $cleanKel = $kelasName;
                    $exactKel = $kelasName . ' (Semester Aktif ' . $currentKrs->semester . ')';

                    $meetings = \App\Models\Akademik\PertemuanKuliah::whereIn('mata_kuliah_id', $mataKuliahIds)
                        ->where(function ($q) use ($cleanKel, $exactKel) {
                            $q->where('kelompok', $exactKel)
                              ->orWhere('kelompok', 'like', $cleanKel . ' %')
                              ->orWhere('kelompok', $cleanKel);
                        })
                        ->get();

                    $meetingIds = $meetings->pluck('id');

                    if ($meetingIds->isNotEmpty()) {
                        $totalMeetings = $meetingIds->count();

                        $totalHadir = \App\Models\Akademik\AbsensiMahasiswa::whereIn('pertemuan_id', $meetingIds)
                            ->where('mahasiswa_id', $user->id)
                            ->where('status', 'Hadir')
                            ->count();

                        $kehadiran = round(($totalHadir / $totalMeetings) * 100, 2);
                    }
                }

                // 2. Calculate Tugas Pending
                $gradedCoursesCount = NilaiMahasiswa::where('mahasiswa_id', $user->id)
                    ->whereIn('mata_kuliah_id', $mataKuliahIds)
                    ->whereNotNull('nilai_akhir')
                    ->count();

                $tugasPending = max(0, $totalMataKuliah - $gradedCoursesCount);
            }
        }

        $ipk = (float) NilaiMahasiswa::calculateGPA($user->id);
        $hariIni = $this->getTodayIndonesianDay();
        $jadwalHariIni = $this->queryMahasiswaJadwal($user, $hariIni, $mataKuliahIds);

        $stats = [
            'semester_aktif' => (int) ($user->semester ?? 1),
            'total_mata_kuliah' => $totalMataKuliah,
            'tugas_pending' => $tugasPending,
            'kehadiran' => $kehadiran . '%',
            'ipk' => number_format($ipk, 2, '.', ''),
            'total_tagihan' => 'Rp ' . number_format($tagihanPending, 0, ',', '.'),
            'tagihan_pending' => 'Rp ' . number_format($tagihanPending, 0, ',', '.'),
            'tagihan_pending_raw' => (float) $tagihanPending,
            'total_terbayar' => 'Rp ' . number_format($totalTerbayar, 0, ',', '.'),
            'total_terbayar_raw' => (float) $totalTerbayar,
            'deposit_balance' => (float) ($user->deposit_balance ?? 0),
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'user_info' => [
                    'name' => $user->name,
                    'nim' => $user->numb_nim,
                    'photo' => $user->photo,
                    'prodi' => $user->prodi->name ?? '-',
                    'kelas' => $user->kelas->name ?? '-',
                    'tahun_akademik' => $user->taka->name ?? '-',
                    'semester' => (int) ($user->semester ?? 1),
                    'status' => $user->type,
                    'is_terminal' => $user->isTerminal(),
                ],
                'stats' => $stats,
                'jadwal_hari_ini' => $jadwalHariIni->map(fn ($j) => $this->formatJadwal($j))->values(),
                'dosen_penasehat' => [
                    'name' => $user->dosenPenasehat->name ?? '-',
                    'email' => $user->dosenPenasehat->email ?? '-',
                    'photo' => $user->dosenPenasehat->photo ?? null,
                ]
            ]
        ]);
    }

    /**
     * Get Jadwal Kuliah for Mahasiswa
     */
    public function getJadwal(Request $request)
    {
        $user = $request->user();
        $hari = $request->get('hari');

        $mataKuliahIds = collect();
        $latestKrs = KrsMahasiswa::where('mahasiswa_id', $user->id)
            ->orderByDesc('semester')
            ->first();
        if ($latestKrs) {
            $mataKuliahIds = KrsDetailMahasiswa::where('krs_mahasiswa_id', $latestKrs->id)
                ->pluck('mata_kuliah_id');
        }

        $jadwal = $this->queryMahasiswaJadwal($user, $hari, $mataKuliahIds)
            ->map(fn ($item) => $this->formatJadwal($item))
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $jadwal,
        ]);
    }

    /**
     * Get KRS for Mobile
     */
    public function getKrs(Request $request)
    {
        $user = $request->user();
        $semester = (int) $request->get('semester', $user->semester ?: 1);

        $krs = KrsMahasiswa::where('mahasiswa_id', $user->id)
            ->where('semester', $semester)
            ->with(['details.mataKuliah.dosen1', 'tahunAkademik'])
            ->first();

        $availableCourses = MataKuliah::where('semester', $semester)
            ->when($user->prodi_id, fn ($q) => $q->where('prodi_id', $user->prodi_id))
            ->with('dosen1')
            ->orderBy('name')
            ->get();

        $webs = \App\Models\Pengaturan\WebSetting::getSettings();

        return response()->json([
            'status' => 'success',
            'data' => [
                'current_krs' => $krs,
                'available_courses' => $availableCourses,
                'selected_semester' => $semester,
                'max_semester' => max((int) ($user->semester ?? 1), 8),
                'krs_locked' => $webs ? $webs->isKrsLocked($semester) : false,
                'krs_lock_message' => $webs ? $webs->getKrsLockMessage() : null,
                'is_terminal' => $user->isTerminal(),
            ]
        ]);
    }

    /**
     * Save KRS from Mobile
     */
    public function saveKrs(Request $request)
    {
        $user = $request->user();

        if ($user->isTerminal()) {
            return response()->json(['status' => 'error', 'message' => 'Akses KRS ditolak karena akun Anda sedang dibekukan.'], 403);
        }

        $request->validate([
            'mata_kuliah_ids' => 'required|array|min:1',
            'mata_kuliah_ids.*' => 'integer|exists:mata_kuliahs,id',
            'semester' => 'required|integer|min:1|max:14'
        ]);

        $semester = (int) $request->semester;

        $webs = \App\Models\Pengaturan\WebSetting::getSettings();
        if ($webs && $webs->isKrsLocked($semester)) {
            return response()->json(['status' => 'error', 'message' => $webs->getKrsLockMessage()], 403);
        }

        $activeCuti = \App\Models\Akademik\PengajuanCuti::where('mahasiswa_id', $user->id)
            ->where('semester', $semester)
            ->where('status', 'disetujui')
            ->exists();

        if ($activeCuti) {
            return response()->json(['status' => 'error', 'message' => 'Pengisian KRS ditolak karena berstatus Cuti Akademik pada semester ini.'], 422);
        }

        $existingKrs = KrsMahasiswa::where('mahasiswa_id', $user->id)
            ->where('semester', $semester)
            ->first();

        if ($existingKrs && $existingKrs->status !== 'draft') {
            return response()->json(['status' => 'error', 'message' => 'KRS tidak dapat diubah karena sudah disubmit atau disetujui.'], 422);
        }

        $tahunAkademik = TahunAkademik::where('status', 'aktif')->first();

        if (!$tahunAkademik) {
            return response()->json(['status' => 'error', 'message' => 'Tahun akademik aktif tidak ditemukan'], 422);
        }

        DB::beginTransaction();
        try {
            $krs = KrsMahasiswa::updateOrCreate(
                ['mahasiswa_id' => $user->id, 'semester' => $semester],
                ['tahun_akademik_id' => $tahunAkademik->id, 'tanggal_pengisian' => now(), 'status' => 'draft']
            );

            $krs->details()->delete();
            $totalSks = 0;

            foreach (array_unique($request->mata_kuliah_ids) as $mkId) {
                $mk = MataKuliah::find($mkId);
                if ($mk) {
                    if ($user->prodi_id && $mk->prodi_id && (int) $mk->prodi_id !== (int) $user->prodi_id) {
                        continue;
                    }
                    $sks = (int) ($mk->bsks ?? $mk->sks ?? 0);
                    $totalSks += $sks;
                    if ($totalSks > 24) {
                        DB::rollBack();
                        return response()->json(['status' => 'error', 'message' => 'Total SKS melebihi batas maksimal (24 SKS).'], 422);
                    }
                    KrsDetailMahasiswa::create([
                        'krs_mahasiswa_id' => $krs->id,
                        'mata_kuliah_id' => $mkId,
                        'sks' => $sks,
                        'status' => 'aktif'
                    ]);
                }
            }

            $krs->update(['total_sks' => $totalSks]);
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'KRS berhasil disimpan']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan sistem saat menyimpan KRS.'], 500);
        }
    }

    /**
     * Get KHS for Mobile
     */
    public function getKhs(Request $request)
    {
        $user = $request->user();
        $semester = (int) $request->get('semester', $user->semester ?: 1);

        $grades = NilaiMahasiswa::getSemesterGrades($user->id, $semester);
        $gpa = NilaiMahasiswa::calculateGPA($user->id, $semester);

        return response()->json([
            'status' => 'success',
            'data' => [
                'grades' => $grades,
                'semester_gpa' => $gpa,
                'selected_semester' => $semester,
                'max_semester' => max((int) ($user->semester ?? 1), 8),
            ]
        ]);
    }

    /**
     * Get Transcript for Mobile
     */
    public function getTranskrip(Request $request)
    {
        $user = $request->user();
        $grades = NilaiMahasiswa::getTranscript($user->id);
        $cgpa = NilaiMahasiswa::calculateGPA($user->id);
        $totalSks = $grades->sum(fn ($g) => (int) ($g->mataKuliah->bsks ?? 0));

        return response()->json([
            'status' => 'success',
            'data' => [
                'grades' => $grades,
                'cumulative_gpa' => $cgpa,
                'total_sks' => $totalSks,
            ]
        ]);
    }

    /**
     * Get Tagihan for Mobile
     */
    public function getTagihan(Request $request)
    {
        $user = $request->user();
        $tagihan = TagihanKuliah::where('mahasiswa_id', $user->id)
            ->with('group')
            ->orderByRaw("CASE WHEN LOWER(status) IN ('pending', 'cicilan') THEN 0 ELSE 1 END")
            ->orderBy('due_date')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tagihan
        ]);
    }

    /**
     * Get Payment History for Mobile
     */
    public function getPaymentHistory(Request $request)
    {
        $user = $request->user();
        $history = PaymentTransaction::where('mahasiswa_id', $user->id)
            ->with(['tagihan', 'paymentMethod'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $history
        ]);
    }

    private function getTodayIndonesianDay(): string
    {
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $hariIndonesia[now()->format('l')] ?? 'Senin';
    }

    private function queryMahasiswaJadwal(Mahasantri $user, ?string $hari, $mataKuliahIds)
    {
        $query = JadwalKuliah::with(['mataKuliah', 'dosen', 'ruang', 'waktuKuliah', 'jenisKelas', 'kelas']);

        if ($user->kelas_id) {
            $query->whereHas('kelas', function ($q) use ($user) {
                $q->where('kelas.id', $user->kelas_id);
            });
        } elseif ($mataKuliahIds && $mataKuliahIds->isNotEmpty()) {
            $query->whereIn('matkul_id', $mataKuliahIds);
        } else {
            return collect();
        }

        if (!empty($hari)) {
            $query->where('hari', $hari);
        }

        return $query->get()->sortBy(function ($item) {
            $dayIndex = self::DAY_ORDER[$item->hari] ?? 99;
            $timeStart = $item->waktuKuliah->time_start ?? '99:99:99';
            return sprintf('%02d-%s', $dayIndex, $timeStart);
        })->values();
    }

    private function formatJadwal(JadwalKuliah $item): array
    {
        return [
            'id' => $item->id,
            'code' => $item->code,
            'hari' => $item->hari,
            'tanggal' => $item->tanggal,
            'metode' => $item->metode,
            'link' => $item->link,
            'bsks' => (int) ($item->bsks ?? 0),
            'pertemuan' => (int) ($item->pertemuan ?? 0),
            'mata_kuliah' => $item->mataKuliah ? [
                'id' => $item->mataKuliah->id,
                'code' => $item->mataKuliah->code,
                'name' => $item->mataKuliah->name,
                'bsks' => (int) ($item->mataKuliah->bsks ?? $item->bsks ?? 0),
                'semester' => (int) ($item->mataKuliah->semester ?? 0),
            ] : null,
            'dosen' => $item->dosen ? [
                'id' => $item->dosen->id,
                'name' => $item->dosen->name,
                'photo' => $item->dosen->photo,
            ] : null,
            'ruang' => $item->ruang ? [
                'id' => $item->ruang->id,
                'name' => $item->ruang->name,
                'code' => $item->ruang->code ?? null,
            ] : null,
            'waktu' => $item->waktuKuliah ? [
                'id' => $item->waktuKuliah->id,
                'name' => $item->waktuKuliah->name,
                'time_start' => $item->waktuKuliah->time_start,
                'time_ended' => $item->waktuKuliah->time_ended,
            ] : null,
            'kelas' => $item->kelas->pluck('name')->values(),
        ];
    }
}
