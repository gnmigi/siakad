<?php

namespace App\Models\Akademik;

use App\Models\Dosen;
use App\Models\NilaiMahasiswa;
use App\Services\LogAktivitasService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PertemuanKuliah extends Model
{
    use HasFactory;

    protected $guarded = []; // Mengizinkan insert data masal

    protected $casts = [
        'is_dosen_pengganti' => 'boolean',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function asdos()
    {
        return $this->belongsTo(Dosen::class, 'asdos_id');
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiMahasiswa::class, 'pertemuan_id');
    }

    /**
     * Cancel/delete a class meeting, purge its attendance rows, and resync active participation grades.
     */
    public static function cancelSessionAndSyncGrades(int $pertemuanId): array
    {
        $pertemuanSnapshot = null;
        $summary = DB::transaction(function () use ($pertemuanId, &$pertemuanSnapshot) {
            $pertemuan = self::with('mataKuliah')->findOrFail($pertemuanId);
            $pertemuanSnapshot = clone $pertemuan;
            $mkId = (int) $pertemuan->mata_kuliah_id;
            $kelompok = (string) ($pertemuan->kelompok ?? '');
            $cleanKel = explode(' (', $kelompok)[0];

            $summary = [
                'id' => $pertemuan->id,
                'mata_kuliah' => $pertemuan->mataKuliah->name ?? ('MK #' . $mkId),
                'kelompok' => $kelompok ?: '-',
                'pertemuan_ke' => (int) $pertemuan->pertemuan_ke,
                'tanggal' => $pertemuan->tanggal,
            ];

            $affectedMhsIds = AbsensiMahasiswa::where('pertemuan_id', $pertemuan->id)
                ->pluck('mahasiswa_id')
                ->unique()
                ->values();

            $summary['deleted_absensi'] = AbsensiMahasiswa::where('pertemuan_id', $pertemuan->id)->delete();
            $pertemuan->delete();

            if ($affectedMhsIds->isEmpty()) {
                return $summary;
            }

            $remainingIds = self::where('mata_kuliah_id', $mkId)
                ->when($cleanKel !== '', function ($q) use ($kelompok, $cleanKel) {
                    $q->where(function ($sub) use ($kelompok, $cleanKel) {
                        $sub->where('kelompok', $kelompok)
                            ->orWhere('kelompok', 'like', $cleanKel . ' %')
                            ->orWhere('kelompok', $cleanKel);
                    });
                })
                ->pluck('id');

            $remainingCount = $remainingIds->count();
            $hadirCounts = $remainingCount > 0
                ? AbsensiMahasiswa::whereIn('pertemuan_id', $remainingIds)
                    ->whereIn('mahasiswa_id', $affectedMhsIds)
                    ->where('status', 'Hadir')
                    ->groupBy('mahasiswa_id')
                    ->selectRaw('mahasiswa_id, COUNT(*) as hadir_count')
                    ->pluck('hadir_count', 'mahasiswa_id')
                : collect();

            $existingGrades = DB::table('nilai_mahasiswa')
                ->where('mata_kuliah_id', $mkId)
                ->whereIn('mahasiswa_id', $affectedMhsIds)
                ->get();

            foreach ($existingGrades as $nilai) {
                $newQuiz = $remainingCount > 0
                    ? round((((int) ($hadirCounts[$nilai->mahasiswa_id] ?? 0)) / $remainingCount) * 100, 2)
                    : 0;

                NilaiMahasiswa::syncParticipationScore(
                    $mkId,
                    (int) $nilai->mahasiswa_id,
                    (int) $nilai->dosen_id,
                    (float) $newQuiz,
                    $remainingCount === 0
                );
            }

            return $summary;
        });

        $desc = sprintf(
            'Membatalkan Sesi Absensi %s — %s, Pertemuan Ke-%d (%s, %d catatan hadir dihapus)',
            $summary['mata_kuliah'],
            $summary['kelompok'],
            $summary['pertemuan_ke'],
            $summary['tanggal'] ? date('d/m/Y', strtotime($summary['tanggal'])) : '-',
            $summary['deleted_absensi'] ?? 0
        );
        LogAktivitasService::logEntry('delete', $pertemuanSnapshot, $desc, $summary);

        return $summary;
    }
}
