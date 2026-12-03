<?php

namespace App\Http\Controllers\Api\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Akademik\JadwalKuliah;
use App\Models\Akademik\MataKuliah;
use App\Models\Mahasantri;
use App\Models\NilaiMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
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
     * Get Dosen Profile
     */
    public function getProfile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'code' => $user->code ?? '-',
                'name' => $user->name,
                'title_front' => $user->title_front,
                'title_behind' => $user->title_behind,
                'email' => $user->email,
                'phone' => $user->phone,
                'nidn' => $user->numb_nidn ?? '-',
                'role_label' => $user->type,
                'photo' => $user->photo,
                'address' => $user->domicile_addres ?: ($user->ktp_addres ?: '-'),
            ]
        ]);
    }

    /**
     * Get Dashboard Summary for Dosen
     */
    public function getDashboard(Request $request)
    {
        $user = $request->user();

        $mataKuliah = MataKuliah::where(function ($query) use ($user) {
            $query->where('dosen1_id', $user->id)
                ->orWhere('dosen2_id', $user->id)
                ->orWhere('dosen3_id', $user->id);
        })->orderBy('name')->get();

        $totalMataKuliah = $mataKuliah->count();
        $mataKuliahIds = $mataKuliah->pluck('id');

        $totalMahasiswa = 0;
        $tugasPending = 0;

        if ($mataKuliahIds->isNotEmpty()) {
            $krsMahasiswaCount = DB::table('krs_detail_mahasiswa as kd')
                ->join('krs_mahasiswa as km', 'kd.krs_mahasiswa_id', '=', 'km.id')
                ->whereIn('kd.mata_kuliah_id', $mataKuliahIds)
                ->distinct('km.mahasiswa_id')
                ->count('km.mahasiswa_id');

            $prodiIds = $mataKuliah->pluck('prodi_id')->filter()->unique();
            $prodiMahasiswaCount = $prodiIds->isNotEmpty()
                ? Mahasantri::whereIn('prodi_id', $prodiIds)->count()
                : 0;

            $totalMahasiswa = max($krsMahasiswaCount, $prodiMahasiswaCount);

            // Compute pending grades without per-course N+1 queries
            $prodiCounts = $prodiIds->isNotEmpty()
                ? Mahasantri::whereIn('prodi_id', $prodiIds)
                    ->whereNotNull('name')
                    ->selectRaw('prodi_id, COUNT(*) as total')
                    ->groupBy('prodi_id')
                    ->pluck('total', 'prodi_id')
                : collect();

            $krsCourseCounts = DB::table('krs_detail_mahasiswa as kd')
                ->join('krs_mahasiswa as km', 'kd.krs_mahasiswa_id', '=', 'km.id')
                ->whereIn('kd.mata_kuliah_id', $mataKuliahIds)
                ->selectRaw('kd.mata_kuliah_id, COUNT(DISTINCT km.mahasiswa_id) as total')
                ->groupBy('kd.mata_kuliah_id')
                ->pluck('total', 'mata_kuliah_id');

            $gradedCounts = NilaiMahasiswa::whereIn('mata_kuliah_id', $mataKuliahIds)
                ->where('dosen_id', $user->id)
                ->whereNotNull('nilai_akhir')
                ->selectRaw('mata_kuliah_id, COUNT(DISTINCT mahasiswa_id) as total')
                ->groupBy('mata_kuliah_id')
                ->pluck('total', 'mata_kuliah_id');

            foreach ($mataKuliah as $mk) {
                $expectedStudents = (int) ($prodiCounts[$mk->prodi_id] ?? 0);
                if ($expectedStudents === 0) {
                    $expectedStudents = (int) ($krsCourseCounts[$mk->id] ?? 0);
                }
                $graded = (int) ($gradedCounts[$mk->id] ?? 0);
                $tugasPending += max(0, $expectedStudents - $graded);
            }
        }

        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hariIni = $hariIndonesia[now()->format('l')] ?? 'Senin';

        $jadwalHariIni = JadwalKuliah::with(['mataKuliah', 'ruang', 'waktuKuliah', 'kelas'])
            ->where('dosen_id', $user->id)
            ->where('hari', $hariIni)
            ->get()
            ->sortBy(fn ($item) => $item->waktuKuliah->time_start ?? '99:99:99')
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user_info' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'nidn' => $user->numb_nidn ?? '-',
                    'photo' => $user->photo,
                ],
                'stats' => [
                    'total_mata_kuliah' => $totalMataKuliah,
                    'total_mahasiswa' => $totalMahasiswa,
                    'tugas_pending' => $tugasPending,
                    'pertemuan_hari_ini' => $jadwalHariIni->count(),
                ],
                'jadwal_hari_ini' => $jadwalHariIni->map(fn ($item) => $this->formatJadwal($item))->values(),
            ]
        ]);
    }

    /**
     * Get Teaching Schedule for Dosen
     */
    public function getJadwal(Request $request)
    {
        $user = $request->user();
        $hari = $request->get('hari');

        $query = JadwalKuliah::with(['mataKuliah', 'ruang', 'waktuKuliah', 'jenisKelas', 'kelas'])
            ->where('dosen_id', $user->id);

        if (!empty($hari)) {
            $query->where('hari', $hari);
        }

        $jadwal = $query->get()
            ->sortBy(function ($item) {
                $dayIndex = self::DAY_ORDER[$item->hari] ?? 99;
                $timeStart = $item->waktuKuliah->time_start ?? '99:99:99';
                return sprintf('%02d-%s', $dayIndex, $timeStart);
            })
            ->values()
            ->map(fn ($item) => $this->formatJadwal($item));

        return response()->json([
            'status' => 'success',
            'data' => $jadwal,
        ]);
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
